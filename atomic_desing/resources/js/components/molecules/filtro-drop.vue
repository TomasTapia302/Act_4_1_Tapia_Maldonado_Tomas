<!--
  Componente Molécula: Filtro Dropdown
  
  Descripción:
  Menú desplegable para seleccionar opciones de filtrado. Se abre/cierra al hacer clic en el header.
  Muestra la opción seleccionada y resalta la activa.
  
  Props:
  - modelValue: Valor actualmente seleccionado (para v-model)
  - options: Array de objetos con {label: string, value: string} - opciones del dropdown
  - placeholder: Texto cuando no hay selección - por defecto 'Seleccionar...'
  
  Eventos:
  - update:modelValue: Emitido al seleccionar una opción, permite usar v-model.
  
  Uso:
  <filtro-dropdown v-model="departamento" :options="[{label: 'Todos', value: ''}]" />
-->
<template>
  <div class="filtro-drop">
    <div class="filtro-drop__header" @click="isOpen = !isOpen">
      <span>{{ selectedLabel }}</span>
      <icono :name="isOpen ? 'close' : 'filter'" :size="20" />
    </div>
    
    <div v-if="isOpen" class="filtro-drop__menu">
      <div 
        v-for="option in options" 
        :key="option.value"
        class="filtro-drop__item"
        :class="{ active: modelValue === option.value }"
        @click="selectOption(option)"
      >
        {{ option.label }}
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import Icono from '../atoms/icono.vue';

const props = defineProps({
  modelValue: String,
  options: Array,
  placeholder: {
    type: String,
    default: 'Seleccionar...'
  }
});

const emit = defineEmits(['update:modelValue']);

const isOpen = ref(false);

const selectedLabel = computed(() => {
  const selected = props.options?.find(opt => opt.value === props.modelValue);
  return selected?.label || props.placeholder;
});

const selectOption = (option) => {
  emit('update:modelValue', option.value);
  isOpen.value = false;
};
</script>

<style>
.filtro-drop {
  position: relative;
  width: 100%;
}

.filtro-drop__header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 16px;
  background-color: #F5F5F5;
  border-radius: 8px;
  cursor: pointer;
}

.filtro-drop__header:hover {
  background-color: #E0E0E0;
}

.filtro-drop__menu {
  position: absolute;
  top: calc(100% + 8px);
  left: 0;
  right: 0;
  background: white;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  z-index: 10;
  max-height: 300px;
  overflow-y: auto;
}

.filtro-drop__item {
  padding: 12px 16px;
  cursor: pointer;
  font-size: 14px;
}

.filtro-drop__item:hover {
  background-color: #F5F5F5;
}

.filtro-drop__item.active {
  background-color: var(--color-primary);
  color: white;
  font-weight: 600;
}
</style>