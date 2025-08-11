<x-layouts.app :title="__('Dashboard')" class="bg-gray-900 text-white">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-4">
        <div class="grid grid-cols-1 md:grid-cols-7 gap-4">
            <div
                class="relative h-36 rounded-xl border border-purple-800 bg-gradient-to-tr from-purple-900 via-purple-700 to-purple-600 shadow-lg flex flex-col items-center justify-center text-white font-bold text-lg tracking-wide p-4">
                <span>Servicios</span>
                <span class="mt-2 text-3xl">{{ $totalServices }}</span>
            </div>

            <div
                class="relative h-36 rounded-xl border border-purple-800 bg-gradient-to-tr from-purple-900 via-purple-700 to-purple-600 shadow-lg flex flex-col items-center justify-center text-white font-bold text-lg tracking-wide p-4">
                <span>Categorías</span>
                <span class="mt-2 text-3xl">{{ $totalCategories }}</span>
            </div>

            <div
                class="relative h-36 rounded-xl border border-purple-800 bg-gradient-to-tr from-purple-900 via-purple-700 to-purple-600 shadow-lg flex flex-col items-center justify-center text-white font-bold text-lg tracking-wide p-4">
                <span>Comentarios</span>
                <span class="mt-2 text-3xl">{{ $totalComments }}</span>
            </div>

            <div
                class="relative h-36 rounded-xl border border-purple-800 bg-gradient-to-tr from-purple-900 via-purple-700 to-purple-600 shadow-lg flex flex-col items-center justify-center text-white font-bold text-lg tracking-wide p-4">
                <span>Posts</span>
                <span class="mt-2 text-3xl">{{ $totalPosts }}</span>
            </div>

            <div
                class="relative h-36 rounded-xl border border-purple-800 bg-gradient-to-tr from-purple-900 via-purple-700 to-purple-600 shadow-lg flex flex-col items-center justify-center text-white font-bold text-lg tracking-wide p-4">
                <span>Contactos</span>
                <span class="mt-2 text-3xl">{{ $totalContacts }}</span>
            </div>

          

            <div
                class="relative h-36 rounded-xl border border-purple-800 bg-gradient-to-tr from-purple-900 via-purple-700 to-purple-600 shadow-lg flex flex-col items-center justify-center text-white font-bold text-lg tracking-wide p-4">
                <span>Banner</span>
                <span class="mt-2 text-3xl">{{ $totalBanners }}</span>
            </div>
        </div>

       
    </div>
</x-layouts.app>
