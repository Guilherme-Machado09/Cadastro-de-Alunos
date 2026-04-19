<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="bg-slate-800 p-8 rounded-lg shadow-2xl border border-white/20 flex justify-between items-center relative overflow-hidden">
                <div class="z-10">
                    <h2 class="text-3xl font-light text-white uppercase tracking-widest">
                        Bem-vindo, <span class="font-bold">{{ Auth::user()->name }}</span>!
                    </h2>
                    <p class="text-gray-400 text-sm mt-2 tracking-wider">Aqui está o resumo geral do sistema TechAcademy hoje.</p>
                </div>
                <div class="absolute right-0 top-0 opacity-5 text-9xl font-bold text-white -mt-8 -mr-8 select-none">
                    TECH
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-slate-800 p-6 rounded-lg shadow-xl border border-white/20 flex flex-col items-center text-center transform transition duration-300 hover:scale-105">
                    <span class="text-gray-400 uppercase tracking-widest text-xs font-bold mb-2">Total de Alunos Matriculados</span>
                    <span class="text-5xl font-extrabold text-white mt-2">{{ $totalAlunos }}</span>
                </div>

                <div class="bg-slate-800 p-6 rounded-lg shadow-xl border border-white/20 flex flex-col items-center text-center transform transition duration-300 hover:scale-105">
                    <span class="text-gray-400 uppercase tracking-widest text-xs font-bold mb-2">Status do Sistema</span>
                    <span class="text-3xl font-light text-green-400 mt-4 tracking-widest uppercase border border-green-400/50 px-4 py-1 rounded-full bg-green-400/10">Online</span>
                </div>

                <div class="bg-slate-800 p-6 rounded-lg shadow-xl border border-white/20 flex flex-col items-center text-center transform transition duration-300 hover:scale-105">
                    <span class="text-gray-400 uppercase tracking-widest text-xs font-bold mb-2">Seu Nível de Acesso</span>
                    <span class="text-3xl font-bold text-white mt-4 tracking-widest uppercase text-blue-400 border border-blue-400/50 px-4 py-1 rounded-full bg-blue-400/10">
                        {{ Auth::user()->tipo }}
                    </span>
                </div>
            </div>

            <div class="bg-slate-800 overflow-hidden shadow-xl sm:rounded-lg border border-white/20">
                <div class="p-6 border-b border-white/20 bg-slate-900/50">
                    <h3 class="text-lg font-bold text-white uppercase tracking-widest">Últimas 5 Matrículas</h3>
                </div>
                
                <table class="w-full text-left text-white border-collapse">
                    <thead class="bg-slate-900 border-b border-white/20">
                        <tr>
                            <th class="px-6 py-4 font-bold uppercase text-xs tracking-widest text-gray-300">Data</th>
                            <th class="px-6 py-4 font-bold uppercase text-xs tracking-widest text-gray-300">Aluno</th>
                            <th class="px-6 py-4 font-bold uppercase text-xs tracking-widest text-gray-300">Curso</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($ultimosAlunos as $aluno)
                            <tr class="border-b border-white/10 hover:bg-slate-700/50 transition">
                                <td class="px-6 py-4 font-mono text-gray-400">{{ $aluno->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-4 font-bold">{{ $aluno->nome }}</td>
                                <td class="px-6 py-4 text-gray-300">{{ $aluno->curso }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-400 font-light uppercase tracking-widest">Ainda não há alunos cadastrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>