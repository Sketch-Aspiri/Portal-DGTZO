<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PortalRole;
use App\Enums\UserStatus;
use App\Http\Requests\ApproveUserRequest;
use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\GrantAccessRequest;
use App\Http\Requests\RejectUserRequest;
use App\Http\Requests\UpdateAccessRequest;
use App\Models\User;
use App\Services\Ecosystem\SubsystemGateway;
use App\Services\UserApprovalService;
use App\Support\Subsistemas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserApprovalController extends Controller
{
    public function __construct(
        private readonly UserApprovalService $approvals,
        private readonly SubsystemGateway $gateway,
    ) {}

    public function index(Request $request): View
    {
        $status = UserStatus::tryFrom((string) $request->query('estado')) ?? UserStatus::Pending;

        $term = trim((string) $request->query('q', ''));
        $term = mb_substr($term, 0, 100);

        $users = User::query()
            ->with(['solicitudAcceso:id,user_id,estado', 'accesos:id,user_id,subsistema'])
            ->where('status', $status->value)
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.addcslashes($term, '\\%_').'%';
                $query->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('email', 'like', $like));
            })
            ->orderBy('created_at')
            ->paginate(20)
            ->withQueryString();

        // Totales por estado para las pestañas (una sola consulta).
        $counts = User::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('users.index', ['users' => $users, 'status' => $status, 'counts' => $counts, 'term' => $term]);
    }

    public function show(Request $request, User $user): View
    {
        $user->load('accesos', 'solicitudAcceso');
        $pending = $user->status === UserStatus::Pending;

        // Dar acceso a una cuenta activa, solo a los sistemas que aún no tiene. A uno mismo, solo un administrador del portal.
        $canGrant = $user->status === UserStatus::Active
            && (! $request->user()->is($user) || $request->user()->portal_role === PortalRole::Administrador);
        $missing = array_values(array_diff(Subsistemas::claves(), $user->accesos->pluck('subsistema')->all()));

        // Gestionar (editar/quitar accesos, dar de baja o reactivar): solo aprobadores, nunca la propia cuenta, y las
        // cuentas con rol amplio solo un administrador del portal.
        $canManage = ! $pending && $this->approvals->canManage($user, $request->user());
        $canEdit = $canManage && $user->status === UserStatus::Active;

        // El formulario ofrece lo que cada subsistema tiene hoy (equipos, estaciones); null = no responde.
        $offered = $pending ? Subsistemas::claves() : array_values(array_unique([
            ...($canGrant ? $missing : []),
            ...($canEdit ? $user->accesos->pluck('subsistema')->all() : []),
        ]));

        return view('users.show', [
            'user' => $user,
            'solicitud' => $user->solicitudAcceso,
            'catalogo' => Subsistemas::todos(),
            'catalogos' => collect($offered)->mapWithKeys(
                fn (string $key): array => [$key => $this->gateway->catalog($key)],
            )->all(),
            'esAdministrador' => $request->user()->portal_role === PortalRole::Administrador,
            'puedeDarAcceso' => $canGrant,
            'puedeGestionar' => $canManage,
            'puedeEditar' => $canEdit,
            'puedeReactivar' => $canManage && $user->status === UserStatus::Inactive && $user->todosLosAccesos()->exists(),
            'faltantes' => $missing,
        ]);
    }

    public function grant(GrantAccessRequest $request, User $user): RedirectResponse
    {
        $this->approvals->grant($user, $request->user(), $request->accesos());

        return redirect()->route('users.show', $user)->with('status', __('portal.access_granted'));
    }

    public function approve(ApproveUserRequest $request, User $user): RedirectResponse
    {
        $this->approvals->approve($user, $request->user(), $request->accesos());

        return redirect()->route('users.show', $user)->with('status', __('portal.approved'));
    }

    public function reject(RejectUserRequest $request, User $user): RedirectResponse
    {
        $this->approvals->reject($user, $request->user(), $request->validated('reason'));

        return redirect()->route('users.index')->with('status', __('portal.rejected'));
    }

    public function create(Request $request): View
    {
        return view('users.create', [
            'catalogo' => Subsistemas::todos(),
            'catalogos' => collect(Subsistemas::claves())->mapWithKeys(fn (string $key): array => [$key => $this->gateway->catalog($key)])->all(),
            'esAdministrador' => $request->user()->portal_role === PortalRole::Administrador,
        ]);
    }

    public function store(CreateUserRequest $request): RedirectResponse
    {
        $user = $this->approvals->createAccount($request->user(), $request->validated('name'), $request->validated('email'), $request->portalRole(), $request->accesos());

        return redirect()->route('users.show', $user)->with('status', __('portal.account_created'));
    }

    public function updateAccess(UpdateAccessRequest $request, User $user, string $subsistema): RedirectResponse
    {
        $datos = $request->accesos()[$subsistema] ?? null;
        abort_if($datos === null, 422);

        $this->approvals->changeAccess($user, $request->user(), $subsistema, $datos);

        return redirect()->route('users.show', $user)->with('status', __('portal.access_changed'));
    }

    public function revokeAccess(Request $request, User $user, string $subsistema): RedirectResponse
    {
        $this->approvals->revokeAccess($user, $request->user(), $subsistema);

        return redirect()->route('users.show', $user)->with('status', __('portal.access_revoked'));
    }

    public function deactivate(Request $request, User $user): RedirectResponse
    {
        $this->approvals->deactivate($user, $request->user());

        return redirect()->route('users.show', $user)->with('status', __('portal.deactivated'));
    }

    public function reactivate(Request $request, User $user): RedirectResponse
    {
        $this->approvals->reactivate($user, $request->user());

        return redirect()->route('users.show', $user)->with('status', __('portal.reactivated'));
    }

    public function invite(Request $request, User $user): RedirectResponse
    {
        $this->approvals->invite($user, $request->user());

        return redirect()->route('users.show', $user)->with('status', __('portal.password_link_sent'));
    }

    public function retry(Request $request, User $user, string $subsistema): RedirectResponse
    {
        $this->approvals->retry($user, $request->user(), $subsistema);

        return redirect()->route('users.show', $user)->with('status', __('portal.retrying'));
    }
}
