<div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

    {{-- Ocorrências recentes --}}
    <x-filament::section>
        <x-slot name="heading">
            Ocorrências recentes
        </x-slot>

        <x-slot name="description">
            Acompanhamento das últimas ocorrências registadas
        </x-slot>

        <div class="space-y-4">
            <div class="flex items-start justify-between gap-3 border-b border-gray-200 pb-4 dark:border-white/10">
                <div>
                    <p class="font-medium text-gray-950 dark:text-white">
                        Fuga de água
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Condomínio Jardim · Hoje
                    </p>
                </div>
                <x-filament::badge color="danger">Urgente</x-filament::badge>
            </div>

            <div class="flex items-start justify-between gap-3 border-b border-gray-200 pb-4 dark:border-white/10">
                <div>
                    <p class="font-medium text-gray-950 dark:text-white">
                        Iluminação avariada
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Edifício Central · Ontem
                    </p>
                </div>
                <x-filament::badge color="warning">Normal</x-filament::badge>
            </div>

            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="font-medium text-gray-950 dark:text-white">
                        Elevador com anomalia
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Residencial do Parque · 05/12/2026
                    </p>
                </div>
                <x-filament::badge color="danger">Urgente</x-filament::badge>
            </div>
        </div>
    </x-filament::section>

    {{-- Próximas assembleias --}}
    <x-filament::section>
        <x-slot name="heading">
            Próximas assembleias
        </x-slot>

        <x-slot name="description">
            Assembleias agendadas para os próximos dias
        </x-slot>

        <div class="space-y-4">
            <div class="flex items-center gap-4 border-b border-gray-200 pb-4 dark:border-white/10">
                <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-lg bg-primary-50 text-primary-700 dark:bg-primary-400/10 dark:text-primary-400">
                    <span class="text-xs font-medium uppercase">Dez</span>
                    <span class="text-xl font-bold">12</span>
                </div>
                <div>
                    <p class="font-medium text-gray-950 dark:text-white">
                        Condomínio Jardim
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        18:30 · Assembleia ordinária
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-4 border-b border-gray-200 pb-4 dark:border-white/10">
                <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-lg bg-primary-50 text-primary-700 dark:bg-primary-400/10 dark:text-primary-400">
                    <span class="text-xs font-medium uppercase">Dez</span>
                    <span class="text-xl font-bold">15</span>
                </div>
                <div>
                    <p class="font-medium text-gray-950 dark:text-white">
                        Residencial do Parque
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        19:00 · Assembleia extraordinária
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-lg bg-primary-50 text-primary-700 dark:bg-primary-400/10 dark:text-primary-400">
                    <span class="text-xs font-medium uppercase">Dez</span>
                    <span class="text-xl font-bold">18</span>
                </div>
                <div>
                    <p class="font-medium text-gray-950 dark:text-white">
                        Edifício Central
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        18:00 · Assembleia ordinária
                    </p>
                </div>
            </div>
        </div>
    </x-filament::section>

</div>