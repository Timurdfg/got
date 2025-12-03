<div>
        <section class="text-gray-600 body-font">
        <div class="container px-5 py-2 mx-auto">
            <div class="flex flex-col text-center w-full">
                <h2 class="sm:text-2xl text-xl font-medium title-font mb-4 text-gray-900">List Product</h2>
                <div class="flex justify-between">
                    <select wire:model="limit" wire:change="changeLimit" class="border border-gray-300 py-1">
                        @foreach ($list_paginate as $item)
                            <option value="{{ $item }}">{{ $item }}</option>
                        @endforeach
                    </select>
                   <input wire:model.live.debounce.300ms="search" type="text" placeholder="Seach..."
                        class="border border-gray-300 p-1">
                </div>
                @if (count($products) < 1)
                    Product not found
                @else
                    <table class="w-full">
                    <thead>
                        <tr class="grid grid-cols-[1fr_1fr_1fr_1fr] justify-items-start items-center p-2">
                            @foreach ($fields as $key => $field)

                            <th wire:click='changeField("{{ $field }}")' class="cursor-pointer" wire:key='{{ $key }}'>
                                <x-sort :field="$field" :orderByField="$orderByField" :direction="$orderByDirection" />
                            </th>

                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr class="grid grid-cols-[1fr_1fr_1fr_1fr] justify-items-start items-center p-2 odd:bg-white even:bg-gray-300"
                            wire:key="{{ $product->id }}">
                            <td class="font-medium">{{ $product->id }}</td>
                            <td class="truncate font-medium">{{ $product->name }}</td>
                            <td class="justify-center">{{ $product->category->name ?? 'Not Category' }}</td>
                            <td>${{ number_format($product->price, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
</table>
                    {{ $products->links() }}
                @endif

            </div>

        </div>
    </section>
</div>
