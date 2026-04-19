<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email" class="block text-sm font-bold uppercase tracking-wider text-white mb-2">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                   class="block w-full bg-slate-900 border border-white/50 text-white focus:border-white focus:ring focus:ring-white/20 rounded-md shadow-sm p-3">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
        </div>

        <div class="mt-6">
            <label for="password" class="block text-sm font-bold uppercase tracking-wider text-white mb-2">Senha</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="block w-full bg-slate-900 border border-white/50 text-white focus:border-white focus:ring focus:ring-white/20 rounded-md shadow-sm p-3">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-white bg-slate-900 text-white shadow-sm focus:ring-white/20" name="remember">
                <span class="ml-2 text-sm text-gray-300">Lembrar meu acesso</span>
            </label>
        </div>

        <div class="flex flex-col space-y-6 mt-8">
            <div class="flex items-center justify-between">
                @if (Route::has('password.request'))
                    <a class="text-sm text-gray-400 hover:text-white transition" href="{{ route('password.request') }}">
                        Esqueceu a senha?
                    </a>
                @endif

                <button type="submit" class="ml-3 px-6 py-2 bg-transparent border border-white text-white font-bold uppercase tracking-widest hover:bg-white hover:text-slate-900 transition-all rounded-md">
                    Entrar
                </button>
            </div>

            <div class="text-center pt-6 border-t border-white/20">
                <p class="text-sm text-gray-400">
                    Não tem uma conta? 
                    <a href="{{ route('register') }}" class="text-white hover:text-gray-300 transition font-bold tracking-wider uppercase text-xs ml-1 underline decoration-1 underline-offset-4">
                        Registre-se aqui
                    </a>
                </p>
            </div>
        </div>
    </form>
</x-guest-layout>