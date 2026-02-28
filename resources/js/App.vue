<template>
  <div id="root" class="min-h-screen">
    <router-view />
  </div>
</template>

<script setup>
import { defineComponent } from 'vue';

defineComponent({
  name: 'App'
});
</script>

<style scoped>
#root {
  display: flex;
  flex-direction: column;
}
</style>
