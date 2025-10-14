<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Información del Perfil') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Actualiza la información de tu perfil y tu dirección de correo electrónico.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="name" class="form-label">{{ __('Nombre') }}</label>
            
            @php
                $nameChanged = $user->name_changed ?? false;
                $empresa = $user->empresa ?? null;
                $allowsChange = $empresa ? ($empresa->allows_user_name_change ?? false) : false;
                $isReadonly = $nameChanged && !$allowsChange;
                $borderClass = $nameChanged 
                    ? ($allowsChange ? 'border-success' : 'border-warning')
                    : 'border-info';
            @endphp
            
            @if($nameChanged)
                @if($allowsChange)
                    <div class="alert alert-success mt-2 mb-2" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>¡Buenas noticias!</strong> Como tu empresa cambió de nombre recientemente, puedes cambiar tu nombre una vez más.
                    </div>
                @else
                    <div class="alert alert-warning mt-2 mb-2" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Atención:</strong> Ya has cambiado tu nombre una vez
                        @if($user->name_changed_at) 
                            el {{ $user->name_changed_at->format('d/m/Y') }}
                        @endif. 
                        Solo puedes cambiar tu nombre nuevamente si tu empresa cambia su nombre.
                    </div>
                @endif
            @else
                <div class="alert alert-info mt-2 mb-2" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Información:</strong> Solo puedes cambiar tu nombre una vez. Elige cuidadosamente.
                </div>
            @endif
            
            <input id="name" name="name" type="text" 
                class="form-control bg-white text-dark {{ $borderClass }}" 
                value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" 
                @if($isReadonly) readonly title="Ya has cambiado tu nombre. Para cambiarlo nuevamente, la empresa debe cambiar su nombre primero." @endif />
            
            @error('name')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
            
            @if($nameChanged && !$allowsChange)
                <small class="text-muted mt-1 d-block">
                    <i class="fas fa-info-circle me-1"></i>
                    Para habilitar la edición, ve a <a href="{{ route('empresas.edit') }}" class="text-primary">Gestionar Empresa</a> y cambia el nombre de la empresa.
                </small>
            @endif
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Correo Electrónico') }}</label>
            <input id="email" name="email" type="email" class="form-control bg-white text-dark" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            
            @error('email')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Tu correo electrónico no está verificado.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Haz clic aquí para reenviar el correo de verificación.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('Se ha enviado un nuevo enlace de verificación a tu correo electrónico.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary fw-bold px-4">
                {{ __('Guardar') }}
            </button>

            @if (session('status') === 'profile-updated')
                <div class="alert alert-success mb-0 py-2 px-3" x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)">
                    {{ __('¡Guardado!') }}
                </div>
            @endif
        </div>
    </form>
</section>

@if($nameChanged && !$allowsChange)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    
    // Agregar tooltip informativo en hover
    nameInput.addEventListener('mouseenter', function() {
        if (this.hasAttribute('readonly')) {
            this.title = 'Para cambiar tu nombre nuevamente, ve a "Gestionar Empresa" y cambia el nombre de la empresa primero.';
        }
    });
    
    // Mostrar mensaje informativo al hacer clic
    nameInput.addEventListener('click', function(e) {
        if (this.hasAttribute('readonly')) {
            e.preventDefault();
            
            // Crear o actualizar mensaje temporal
            let existingAlert = this.parentNode.querySelector('.temp-alert');
            if (existingAlert) {
                existingAlert.remove();
            }
            
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-info mt-2 small temp-alert';
            alertDiv.innerHTML = '<i class="fas fa-info-circle me-1"></i> Para cambiar tu nombre, primero ve a <a href="{{ route("empresas.edit") }}" class="alert-link">Gestionar Empresa</a> y cambia el nombre de la empresa.';
            this.parentNode.insertBefore(alertDiv, this.nextSibling);
            
            // Remover el mensaje después de 5 segundos
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 5000);
        }
    });
});
</script>
@endpush
@endif
