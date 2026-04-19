<x-app-layout>
    <div x-data="{ openCreate: false }" class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-6 bg-slate-800 p-6 rounded-lg shadow-lg border border-white/20">
                <h2 class="text-2xl font-light text-white uppercase tracking-widest border-b border-white/50 pb-1">
                    Gestão de <span class="font-bold">Alunos</span>
                </h2>
                
                <form method="GET" action="{{ route('alunos.index') }}" class="flex">
                    <input type="text" name="pesquisa" value="{{ $pesquisa ?? '' }}" placeholder="Pesquisar aluno..." class="bg-slate-900 text-white border-white/30 rounded-l-md shadow-sm focus:border-white focus:ring-0 text-sm w-64 placeholder-gray-500">
                    <button type="submit" class="bg-transparent border-y border-r border-white text-white px-4 py-2 rounded-r-md hover:bg-white hover:text-slate-900 transition font-bold uppercase text-sm">Buscar</button>
                    @if($pesquisa)
                        <a href="{{ route('alunos.index') }}" class="ml-3 mt-2 text-xs font-bold text-gray-400 hover:text-white uppercase tracking-wider transition">Limpar</a>
                    @endif
                </form>
            </div>

            @if(session('success'))
                <div class="mb-4 bg-slate-800 border border-white text-white p-4 rounded shadow-lg font-bold">
                    {{ session('success') }}
                </div>
            @endif

            @if(auth()->user()->tipo === 'instrutor')
                <div class="mb-4 flex justify-end">
                    <button @click="openCreate = true" class="bg-white text-slate-900 px-6 py-2 border border-white rounded-md shadow hover:bg-transparent hover:text-white transition-all font-bold uppercase text-sm tracking-wide">
                        + Novo Aluno
                    </button>
                </div>
            @endif

            <div class="bg-slate-800 overflow-hidden shadow-xl sm:rounded-lg border border-white/20">
                <table class="w-full text-left text-white border-collapse table-fixed">
                    <thead class="bg-slate-900 border-b border-white/20">
                        <tr>
                            <th class="px-6 py-4 font-bold uppercase text-xs w-1/4 tracking-widest">Matrícula</th>
                            <th class="px-6 py-4 font-bold uppercase text-xs w-1/3 tracking-widest">Nome</th>
                            <th class="px-6 py-4 font-bold uppercase text-xs w-1/4 tracking-widest">Curso</th>
                            <th class="px-6 py-4 font-bold uppercase text-xs text-right tracking-widest">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($alunos as $aluno)
                        <tr class="border-b border-white/10 hover:bg-slate-700/50 transition">
                            <td class="px-6 py-4 font-mono text-gray-300">{{ $aluno->matricula }}</td>
                            <td class="px-6 py-4 font-bold">{{ $aluno->nome }}</td>
                            <td class="px-6 py-4 text-gray-300">{{ $aluno->curso }}</td>
                            
                            <td class="px-6 py-4 text-right space-x-4" x-data="{ openEdit: false, openDetails: false }">
                                
                                <button @click="openDetails = true" class="text-white hover:text-gray-400 font-bold uppercase text-xs tracking-wider transition underline decoration-1 underline-offset-4">Detalhes</button>

                                @if(auth()->user()->tipo === 'instrutor')
                                    <button @click="openEdit = true" class="text-white hover:text-gray-400 font-bold uppercase text-xs tracking-wider transition underline decoration-1 underline-offset-4">Editar</button>
                                    
                                    <form action="{{ route('alunos.destroy', $aluno) }}" method="POST" class="inline-block">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-white hover:text-red-400 font-bold uppercase text-xs tracking-wider transition underline decoration-1 underline-offset-4" onclick="return confirm('Excluir este aluno definitivamente?')">Excluir</button>
                                    </form>
                                @endif

                                <div x-show="openDetails" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-md text-left">
                                    <div @click.away="openDetails = false" class="bg-slate-800 border border-white rounded-lg p-6 max-w-lg w-full shadow-[0_0_30px_rgba(255,255,255,0.1)]">
                                        <div class="flex justify-between items-center mb-6 border-b border-white/20 pb-2">
                                            <h3 class="text-xl font-light text-white tracking-widest uppercase">Ficha do <span class="font-bold">Aluno</span></h3>
                                            <button @click="openDetails = false" class="text-gray-400 hover:text-white font-bold transition">[ X ]</button>
                                        </div>
                                        <div class="space-y-4 text-sm text-gray-300">
                                            <p><strong class="text-white tracking-wider uppercase text-xs">Nome:</strong> <br> {{ $aluno->nome }}</p>
                                            <p><strong class="text-white tracking-wider uppercase text-xs">Matrícula:</strong> <br> {{ $aluno->matricula }}</p>
                                            <p><strong class="text-white tracking-wider uppercase text-xs">Curso:</strong> <br> {{ $aluno->curso }}</p>
                                            <p><strong class="text-white tracking-wider uppercase text-xs">E-mail:</strong> <br> {{ $aluno->email }}</p>
                                            <p><strong class="text-white tracking-wider uppercase text-xs">Telefone:</strong> <br> {{ $aluno->telefone ?: 'Não informado' }}</p>
                                            <p><strong class="text-white tracking-wider uppercase text-xs">Nascimento:</strong> <br> {{ \Carbon\Carbon::parse($aluno->data_nascimento)->format('d/m/Y') }}</p>
                                        </div>
                                    </div>
                                </div>

                                @if(auth()->user()->tipo === 'instrutor')
                                <div x-show="openEdit" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-md text-left">
                                    <div @click.away="openEdit = false" class="bg-slate-800 border border-white rounded-lg p-6 max-w-2xl w-full shadow-[0_0_30px_rgba(255,255,255,0.1)]">
                                        <div class="flex justify-between items-center mb-6 border-b border-white/20 pb-2">
                                            <h3 class="text-xl font-light text-white tracking-widest uppercase">Editar <span class="font-bold">Aluno</span></h3>
                                            <button @click="openEdit = false" class="text-gray-400 hover:text-white font-bold transition">[ X ]</button>
                                        </div>
                                        <form action="{{ route('alunos.update', $aluno->id) }}" method="POST" class="space-y-4">
                                            @csrf @method('PUT')
                                            <div class="grid grid-cols-2 gap-4">
                                                <div class="col-span-2"><label class="block text-xs font-bold text-white uppercase tracking-wider mb-1">Nome Completo</label><input type="text" name="nome" value="{{ $aluno->nome }}" required class="w-full bg-slate-900 border border-white/30 text-white rounded focus:ring-0 focus:border-white p-2"></div>
                                                <div><label class="block text-xs font-bold text-white uppercase tracking-wider mb-1">E-mail</label><input type="email" name="email" value="{{ $aluno->email }}" required class="w-full bg-slate-900 border border-white/30 text-white rounded focus:ring-0 focus:border-white p-2"></div>
                                                <div><label class="block text-xs font-bold text-white uppercase tracking-wider mb-1">Telefone</label><input type="text" name="telefone" value="{{ $aluno->telefone }}" class="w-full bg-slate-900 border border-white/30 text-white rounded focus:ring-0 focus:border-white p-2"></div>
                                                <div><label class="block text-xs font-bold text-white uppercase tracking-wider mb-1">Matrícula</label><input type="text" name="matricula" value="{{ $aluno->matricula }}" required class="w-full bg-slate-900 border border-white/30 text-white rounded focus:ring-0 focus:border-white p-2"></div>
                                                <div><label class="block text-xs font-bold text-white uppercase tracking-wider mb-1">Nascimento</label><input type="date" name="data_nascimento" value="{{ $aluno->data_nascimento }}" required class="w-full bg-slate-900 border border-white/30 text-white rounded focus:ring-0 focus:border-white p-2"></div>
                                                <div class="col-span-2"><label class="block text-xs font-bold text-white uppercase tracking-wider mb-1">Curso</label><input type="text" name="curso" value="{{ $aluno->curso }}" required class="w-full bg-slate-900 border border-white/30 text-white rounded focus:ring-0 focus:border-white p-2"></div>
                                            </div>
                                            <div class="flex justify-end pt-6"><button type="submit" class="bg-white text-slate-900 px-6 py-2 border border-white rounded font-bold uppercase tracking-widest hover:bg-transparent hover:text-white transition-all">Salvar Alterações</button></div>
                                        </form>
                                    </div>
                                </div>
                                @endif

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-400 font-light uppercase tracking-widest">Nenhum aluno cadastrado no sistema.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(auth()->user()->tipo === 'instrutor')
            <div x-show="openCreate" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-md text-left">
                <div @click.away="openCreate = false" class="bg-slate-800 border border-white rounded-lg p-6 max-w-2xl w-full shadow-[0_0_30px_rgba(255,255,255,0.1)]">
                    <div class="flex justify-between items-center mb-6 border-b border-white/20 pb-2">
                        <h3 class="text-xl font-light text-white tracking-widest uppercase">Novo <span class="font-bold">Aluno</span></h3>
                        <button @click="openCreate = false" class="text-gray-400 hover:text-white font-bold transition">[ X ]</button>
                    </div>
                    <form action="{{ route('alunos.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <div class="col-span-2"><label class="block text-xs font-bold text-white uppercase tracking-wider mb-1">Nome Completo</label><input type="text" name="nome" required class="w-full bg-slate-900 border border-white/30 text-white rounded focus:ring-0 focus:border-white p-2"></div>
                            <div><label class="block text-xs font-bold text-white uppercase tracking-wider mb-1">E-mail</label><input type="email" name="email" required class="w-full bg-slate-900 border border-white/30 text-white rounded focus:ring-0 focus:border-white p-2"></div>
                            <div><label class="block text-xs font-bold text-white uppercase tracking-wider mb-1">Telefone</label><input type="text" name="telefone" class="w-full bg-slate-900 border border-white/30 text-white rounded focus:ring-0 focus:border-white p-2"></div>
                            <div><label class="block text-xs font-bold text-white uppercase tracking-wider mb-1">Matrícula</label><input type="text" name="matricula" required class="w-full bg-slate-900 border border-white/30 text-white rounded focus:ring-0 focus:border-white p-2"></div>
                            <div><label class="block text-xs font-bold text-white uppercase tracking-wider mb-1">Nascimento</label><input type="date" name="data_nascimento" required class="w-full bg-slate-900 border border-white/30 text-white rounded focus:ring-0 focus:border-white p-2"></div>
                            <div class="col-span-2"><label class="block text-xs font-bold text-white uppercase tracking-wider mb-1">Curso</label><input type="text" name="curso" required class="w-full bg-slate-900 border border-white/30 text-white rounded focus:ring-0 focus:border-white p-2"></div>
                        </div>
                        <div class="flex justify-end pt-6"><button type="submit" class="bg-white text-slate-900 px-6 py-2 border border-white rounded font-bold uppercase tracking-widest hover:bg-transparent hover:text-white transition-all">Salvar Aluno</button></div>
                    </form>
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>