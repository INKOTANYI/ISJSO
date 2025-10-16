<template>
  <div class="min-h-screen bg-[var(--light-bg)] text-gray-900">
    <nav class="bg-white border-b">
      <div class="container mx-auto px-4 py-3 flex justify-between items-center">
        <a class="text-xl font-semibold" href="/">New App</a>
        <div class="space-x-4">
          <router-link class="text-gray-700 hover:text-gray-900" :to="{ name: 'home' }">Home</router-link>
          <router-link class="text-gray-700 hover:text-gray-900" :to="{ name: 'dashboard' }">Dashboard</router-link>
        </div>
      </div>
    </nav>
    <main class="container mx-auto px-4 py-8">
      <router-view />
    </main>
  </div>
</template>

<script>
export default {
  name: 'AppLayout',
};
</script>
