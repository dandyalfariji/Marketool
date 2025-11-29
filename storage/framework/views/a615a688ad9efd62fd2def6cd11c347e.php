<header id="navbar" x-data="{ open: false }" class="bg-white/90 backdrop-blur-lg fixed top-0 left-0 right-0 z-50 shadow-md">
    <nav class="container mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center h-16">
        <a href="<?php echo e(route('home')); ?>" class="text-2xl font-bold text-indigo-600">MarkeTool</a>
        <div class="hidden md:flex items-center space-x-8">
            <a href="<?php echo e(route('home')); ?>" class="font-medium <?php echo e(request()->routeIs('home') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600'); ?> transition duration-300">Home</a>

            <a href="<?php echo e(route('media.index')); ?>" class="font-medium <?php echo e(request()->routeIs('media.index') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600'); ?> transition duration-300">Media Update</a>

            <a href="<?php echo e(route('rutinitas.index')); ?>" class="font-medium <?php echo e(request()->routeIs('rutinitas.index') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600'); ?> transition duration-300">Rutinitas</a>

            <a href="<?php echo e(route('jadwal.index')); ?>" class="font-medium <?php echo e(request()->routeIs('jadwal.index') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600'); ?> transition duration-300">Jadwal</a>

            <a href="/admin" class="font-medium text-red-500 hover:text-red-700 transition duration-300" target="_blank">
                Admin Panel
            </a>
        </div>

        <button @click="open = !open" id="mobile-menu-button" class="md:hidden text-gray-600 hover:text-indigo-600">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
            </svg>
        </button>
    </nav>

    <div id="mobile-menu" x-show="open" @click.away="open = false" class="md:hidden bg-white shadow-lg border-t border-gray-100" x-cloak>
         <a href="<?php echo e(route('home')); ?>" class="block text-base font-medium text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 transition duration-300 py-3 px-6">Home</a>
         <a href="<?php echo e(route('media.index')); ?>" class="block text-base font-medium text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 transition duration-300 py-3 px-6">Media Update</a>
         <a href="<?php echo e(route('rutinitas.index')); ?>" class="block text-base font-medium text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 transition duration-300 py-3 px-6">Rutinitas</a>
         <a href="<?php echo e(route('jadwal.index')); ?>" class="block text-base font-medium text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 transition duration-300 py-3 px-6">Jadwal</a>
         <hr>
         <a href="/admin" class="block text-base font-medium text-red-500 hover:bg-red-50 hover:text-red-600 transition duration-300 py-3 px-6" target="_blank">Admin Panel</a>
    </div>
</header><?php /**PATH C:\laragon\www\marketool\resources\views/layouts/navigation.blade.php ENDPATH**/ ?>