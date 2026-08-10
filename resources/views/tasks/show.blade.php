<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Task') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-start">
                        <h3 class="text-2xl font-semibold">{{ $task->name }}</h3>
                        <div>
                            <a href="{{ route('tasks.edit', $task) }}">
                                <x-secondary-button>{{ __('Edit') }}</x-secondary-button>
                            </a>
                            <a href="{{ route('tasks.index') }}" class="ml-2">
                                <x-secondary-button>{{ __('Kembali') }}</x-secondary-button>
                            </a>
                        </div>
                    </div>

                    <dl class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <dt class="font-medium text-gray-500">Proyek</dt>
                            <dd class="mt-1">{{ $task->project->name }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500">Ditugaskan Ke</dt>
                            <dd class="mt-1">{{ $task->assignee->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500">Prioritas</dt>
                            <dd class="mt-1">{{ ucfirst($task->priority) }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500">Tenggat</dt>
                            <dd class="mt-1">{{ $task->due_date ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500">Dibuat Pada</dt>
                            <dd class="mt-1">{{ $task->created_at->format('d M Y H:i') }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <dt class="font-medium text-gray-500">Deskripsi</dt>
                        <dd class="mt-1">{{ $task->description ?? '-' }}</dd>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
