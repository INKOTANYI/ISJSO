<template>
  <section>
    <h1 class="text-3xl font-bold mb-4">Welcome to the new application</h1>
    <p class="text-gray-600">This SPA is powered by Vue 3 + Vite + Tailwind.</p>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
      <div class="stat-card p-6 bg-white">
        <h3 class="text-lg font-semibold mb-2">Fast</h3>
        <p>Modern build tooling and SPA routing.</p>
      </div>
      <div class="stat-card p-6 bg-white">
        <h3 class="text-lg font-semibold mb-2">Flexible</h3>
        <p>Incrementally replace legacy Blade views.</p>
      </div>
      <div class="stat-card p-6 bg-white">
        <h3 class="text-lg font-semibold mb-2">Secure</h3>
        <p>Reuse existing Laravel auth and middleware.</p>
      </div>
    </div>
  </section>
</template>

<script>
export default { name: 'HomePage' };
</script>
