<div class="p-6 bg-white rounded shadow w-64 text-center">
    <h2 class="text-xl font-bold mb-4">Counter</h2>

    <div class="text-4xl font-semibold mb-4">
        {{ $count }}
    </div>

    <button wire:click="increment" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
        + Increment
    </button>
</div>