<x-layout>
    <div class="bg-black dark:bg-black text-white dark:text-white p-6">
    If you add "dark" manually to <html class="dark">, this box should turn black with white text.
</div>
        <div class="p-6">
            <h1 class="text-3xl font-bold mb-6">🌙 Dark Mode Toggle</h1>

            <button 
                @click="darkMode = !darkMode" 
                class="px-4 py-2 rounded bg-blue-500 text-white hover:bg-blue-700 dark:bg-yellow-400 dark:text-black transition"
            >
                Toggle Dark Mode
            </button>

            <p class="mt-6">
                This text switches between 
                <span class="font-semibold">light</span> 
                and 
                <span class="font-semibold">dark</span> mode!
            </p>

            <div class="mt-8 bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                <h1 class="text-2xl font-bold hover:text-blue-500">
                    Hello Tailwind + Dark Mode 🚀
                </h1>
                <p class="mt-4">Now everything responds to one toggle ✅</p>
            </div>
        </div>
    </div>
    <div x-data="{ count: 0 }">
    <button @click="count++" class="bg-blue-500 text-white px-4 py-2">
        Click Me
    </button>
    <p>You clicked: <span x-text="count"></span></p>
</div>

</x-layout>

