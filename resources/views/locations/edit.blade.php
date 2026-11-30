<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Location</h2>
    </x-slot>

    <div class="bg-white shadow-sm rounded-lg p-6 max-w-2xl">
        <form method="POST" action="{{ route('locations.update', $location) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">Nama lokasi</label>
                <input type="text" name="name" value="{{ old('name', $location->name) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Kota</label>
                <input type="text" name="city" value="{{ old('city', $location->city) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                @error('city') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Kode negara (2 huruf, mis. ID)</label>
                <input type="text" name="country" maxlength="2" value="{{ old('country', $location->country) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm uppercase">
                @error('country') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Tipe</label>
                <select name="type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                    @foreach (['Port', 'Warehouse', 'Airport'] as $type)
                        <option value="{{ $type }}" @selected(old('type', $location->type) === $type)>{{ $type }}</option>
                    @endforeach
                </select>
                @error('type') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Latitude (-90 sampai 90)</label>
                <input type="text" name="latitude" value="{{ old('latitude', $location->latitude) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                @error('latitude') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Longitude (-180 sampai 180)</label>
                <input type="text" name="longitude" value="{{ old('longitude', $location->longitude) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-sm">
                @error('longitude') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded text-sm">SIMPAN</button>
                <a href="{{ route('locations.index') }}" class="text-sm text-gray-500">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>