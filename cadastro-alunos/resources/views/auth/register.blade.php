<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <label for="name" class="block text-sm font-bold uppercase tracking-wider text-white mb-2">Nome Completo</label>
            <input id="name" class="block w-full bg-slate-900 border border-white/50 text-white focus:border-white focus:ring focus:ring-white/20 rounded-md shadow-sm p-3" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
        </div>

        <div class="mt-6">
            <label for="email" class="block text-sm font-bold uppercase tracking-wider text-white mb-2">E-mail Acadêmico</label>
            <input id="email" class="block w-full bg-slate-900 border border-white/50 text-white focus:border-white focus:ring focus:ring-white/20 rounded-md shadow-sm p-3" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
        </div>

        <div class="mt-6">
            <label for="password" class="block text-sm font-bold uppercase tracking-wider text-white mb-2">Senha</label>
            <input id="password" class="block w-full bg-slate-900 border border-white/50 text-white focus:border-white focus:ring focus:ring-white/20 rounded-md shadow-sm p-3"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
        </div>

        <div class="mt-6">
            <label for="password_confirmation" class="block text-sm font-bold uppercase tracking-wider text-white mb-2">Confirmar Senha</label>
            <input id="password_confirmation" class="block w-full bg-slate-900 border border-white/50 text-white focus:border-white focus:ring focus:ring-white/20 rounded-md shadow-sm p-3"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />
        </div>

        <div class="flex items-center justify-between mt-8">
            <a class="text-sm text-gray-400 hover:text-white transition underline decoration-1 underline-offset-4" href="{{ route('login') }}">
                Já possui conta?
            </a>

            <button type="submit" class="ml-4 px-6 py-2 bg-transparent border border-white text-white font-bold uppercase tracking-widest hover:bg-white hover:text-slate-900 transition-all rounded-md">
                Registrar
            </button>
        </div>
    </form>
</x-guest-layout>