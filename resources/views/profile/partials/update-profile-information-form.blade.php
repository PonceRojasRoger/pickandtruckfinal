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
                $canChange = $user->canChangeName();
                $daysRemaining = $user->daysUntilNameChange();
                $lastChange = $user->last_name_change;
                $borderClass = $canChange ? 'border-success' : 'border-warning';
            @endphp
            
            @if($canChange)
                <div class="alert alert-success mt-2 mb-2" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>✅ Puedes cambiar tu nombre</strong>
                    @if($lastChange)
                        <br><small>Último cambio: {{ $lastChange->format('d/m/Y') }} (hace {{ $lastChange->diffForHumans() }})</small>
                    @else
                        <br><small>Es la primera vez que cambias tu nombre.</small>
                    @endif
                </div>
            @else
                <div class="alert alert-warning mt-2 mb-2" role="alert">
                    <i class="fas fa-clock me-2"></i>
                    <strong>⏳ Debes esperar para cambiar tu nombre</strong>
                    <br>Último cambio: {{ $lastChange->format('d/m/Y H:i') }} ({{ $lastChange->diffForHumans() }})
                    <br><strong>Podrás cambiar nuevamente en: {{ $daysRemaining }} día{{ $daysRemaining != 1 ? 's' : '' }}</strong>
                </div>
            @endif
            
            <input id="name" name="name" type="text" 
                class="form-control bg-white text-dark {{ $borderClass }}" 
                value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" 
                @if(!$canChange) readonly title="Debes esperar {{ $daysRemaining }} días para cambiar tu nombre nuevamente." @endif />
            
            @error('name')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror
            
            @if(!$canChange)
                <small class="text-muted mt-1 d-block">
                    <i class="fas fa-info-circle me-1"></i>
                    Los nombres se pueden cambiar cada 30 días. Próximo cambio disponible: <strong>{{ $lastChange->addDays(30)->format('d/m/Y') }}</strong>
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

@if(!$canChange)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    
    if (nameInput && nameInput.hasAttribute('readonly')) {
        // Mostrar mensaje informativo al hacer clic
        nameInput.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Crear o actualizar mensaje temporal
            let existingAlert = this.parentNode.querySelector('.temp-alert');
            if (existingAlert) {
                existingAlert.remove();
            }
            
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-info mt-2 small temp-alert';
            alertDiv.innerHTML = '<i class="fas fa-clock me-1"></i> Debes esperar {{ $daysRemaining }} día{{ $daysRemaining != 1 ? "s" : "" }} más para cambiar tu nombre. Los cambios están permitidos cada 30 días.';
            this.parentNode.insertBefore(alertDiv, this.nextSibling);
            
            // Remover el mensaje después de 4 segundos
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 4000);
        });
        
        // Agregar efecto visual en hover
        nameInput.addEventListener('mouseenter', function() {
            this.style.cursor = 'not-allowed';
        });
        
        nameInput.addEventListener('mouseleave', function() {
            this.style.cursor = 'default';
        });
    }
});
</script>
@endpush
@endif
