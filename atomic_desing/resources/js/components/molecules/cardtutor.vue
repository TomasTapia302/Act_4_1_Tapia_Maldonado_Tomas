<!--
  Componente Molécula: Card de Tutor
  
  Descripción:
  Tarjeta que muestra información de un tutor (avatar, nombre, departamento). Incluye botón para marcar
  como favorito y botón para ver detalles que abre un modal. Maneja estado local para favoritos y modal.
  
  Props:
  - tutor: Objeto con datos del tutor {id, name, department_name}.
  
  Estado interno:
  - isFavorite: Booleano que indica si está marcado como favorito solo de forma local.
  - showModal: Booleano que controla la visibilidad del modal de detalles.
  
  Uso:
  <card-tutor :tutor="{name: 'Juan Pérez', department_name: 'Matemáticas'}" />
-->
<template>
  <div class="card-tutor">
    <base-avatar :name="tutor.name" />
    
    <div class="card-tutor__info">
      <h3>{{ tutor.name }}</h3>
      <p>{{ tutor.department_name }}</p>
    </div>
    <div class="card-tutor__actions">
      <boton @click="toggleFavorite" variant="icon">
      <icono :name="isFavorite ? 'star' : 'star-outline'" :size="24" />
    </boton>

    <boton @click="showModal = true" variant="primary">Detalles</boton>
    <modaltutor 
      v-if="showModal" 
      :tutor="tutor" 
      @close="showModal = false"
    />
    </div>
    
  </div>
</template>

<script setup>
import { ref } from 'vue';
import BaseAvatar from '../atoms/avatar.vue';
import Icono from '../atoms/icono.vue';
import Boton from '../atoms/boton.vue';
import Modaltutor from './modaltutor.vue';

defineProps({
  tutor: Object
});

const isFavorite = ref(false);
const showModal = ref(false);

const toggleFavorite = () => {
  isFavorite.value = !isFavorite.value;
};
</script>

<style>
.card-tutor {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 16px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.card-tutor:hover {
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
}

.card-tutor__info {
  flex: 1;
}

.card-tutor__info h3 {
  font-size: 18px;
  font-weight: 600;
  margin: 0 0 4px 0;
}

.card-tutor__info p {
  font-size: 14px;
  color: var(--color-secondary);
  margin: 0;
}

.card-tutor__actions {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-direction: column
}
</style>