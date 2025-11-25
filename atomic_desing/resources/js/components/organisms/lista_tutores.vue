<template>
  <div class="lista-tutores">
    <div v-if="tutors.length === 0" class="lista-tutores__empty">
      <icono name="search" :size="48" />
      <p>No se encontraron tutores</p>
    </div>
    
    <div v-else class="lista-tutores__grid">
      <card-tutor 
        v-for="tutor in tutors" 
        :key="tutor.id"
        :tutor="tutor"
      />
    </div>
  </div>
</template>

<script setup>
import CardTutor from '../molecules/cardtutor.vue';
import Icono from '../atoms/icono.vue';

defineProps({
  tutors: {
    type: Array,
    default: () => []
  }
});
</script>
<style>
.lista-tutores {
  width: 100%;
  max-height: 400px;
  overflow-y: auto;
  padding-right: 8px;
}

.lista-tutores__grid {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.lista-tutores__empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 48px 24px;
  text-align: center;
  color: #9E9E9E;
}

.lista-tutores__empty p {
  margin-top: 16px;
  font-size: 14px;
}


.lista-tutores::-webkit-scrollbar {
  width: 6px;
}

.lista-tutores::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}

.lista-tutores::-webkit-scrollbar-thumb {
  background: var(--color-secondary);
  border-radius: 10px;
}

.lista-tutores::-webkit-scrollbar-thumb:hover {
  background: var(--color-primary);
}
</style>