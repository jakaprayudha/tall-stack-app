<div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow space-y-4">

    <h2 class="text-xl font-bold">🛒 Checkout Barang</h2>

    <!-- Nama Produk -->
    <div>
        <p class="font-semibold">Keyboard Mechanical</p>
        <p class="text-sm text-gray-500">
            Rp {{ number_format($price, 0, ',', '.') }}
        </p>
    </div>

    <!-- Qty Control -->
    <div class="flex items-center gap-4">
        <button wire:click="decrement" class="w-10 h-10 rounded bg-gray-200 hover:bg-gray-300 text-xl">
            −
        </button>

        <span class="text-lg font-semibold w-8 text-center">
            {{ $qty }}
        </span>

        <button wire:click="increment" class="w-10 h-10 rounded bg-gray-200 hover:bg-gray-300 text-xl">
            +
        </button>
    </div>

    <!-- Total -->
    <div class="border-t pt-4">
        <p class="flex justify-between text-lg font-semibold">
            <span>Total</span>
            <span class="text-blue-600">
                Rp {{ number_format($this->total, 0, ',', '.') }}
            </span>
        </p>
    </div>

    <!-- Checkout Button -->
    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">
        Checkout
    </button>

</div>