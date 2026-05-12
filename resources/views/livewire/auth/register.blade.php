<div class="mx-auto w-full max-w-md space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-white">Crear cuenta</h1>
        <p class="mt-1 text-sm text-slate-400">Guarda tu progreso y sincroniza entre dispositivos.</p>
    </div>

    <form wire:submit="register" class="space-y-4 rounded-2xl border border-slate-800 bg-slate-900/70 p-6 shadow-lg">
        <div>
            <label for="name" class="block text-xs font-medium text-slate-300">Nombre</label>
            <input wire:model="name" id="name" type="text" required autocomplete="name"
                class="mt-1 block w-full min-h-11 rounded-lg border border-slate-700 bg-slate-950 px-3 text-sm text-white focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500">
            @error('name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="email" class="block text-xs font-medium text-slate-300">Correo</label>
            <input wire:model="email" id="email" type="email" required autocomplete="email"
                class="mt-1 block w-full min-h-11 rounded-lg border border-slate-700 bg-slate-950 px-3 text-sm text-white focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500">
            @error('email') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="block text-xs font-medium text-slate-300">Contraseña</label>
            <input wire:model="password" id="password" type="password" required autocomplete="new-password"
                class="mt-1 block w-full min-h-11 rounded-lg border border-slate-700 bg-slate-950 px-3 text-sm text-white focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500">
            @error('password') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password_confirmation" class="block text-xs font-medium text-slate-300">Confirmar contraseña</label>
            <input wire:model="password_confirmation" id="password_confirmation" type="password" required autocomplete="new-password"
                class="mt-1 block w-full min-h-11 rounded-lg border border-slate-700 bg-slate-950 px-3 text-sm text-white focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500">
        </div>
        <button type="submit" class="flex w-full min-h-11 items-center justify-center rounded-xl bg-teal-600 text-sm font-semibold text-white hover:bg-teal-500">
            Registrarme
        </button>
    </form>

    <p class="text-center text-sm text-slate-400">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" class="font-medium text-teal-400 hover:text-teal-300">Entrar</a>
    </p>
</div>
