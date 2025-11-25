<!--
  Componente Molécula: Barra de Búsqueda
  
  Descripción:
  Combina un input de texto (BaseInput) con un icono de búsqueda. Maneja la entrada del usuario y emite
  los cambios al componente padre mediante v-model. El icono está posicionado absolutamente sobre el input.
  
  Props:
  - modelValue: Valor actual de la búsqueda 
  - placeholder: Texto de ayuda en el campo de búsqueda - por defecto 'Buscar...'
  
  Eventos:
  - update:modelValue: Emitido cuando el usuario escribe, permite usar v-model.
  
  Uso:
  <barra-busqueda v-model="textoBusqueda" placeholder="Buscar tutor..." />
-->
<template>
  <div class="barra-busqueda">
    <div class="barra-busqueda__input-wrapper">
      <base-input
        v-model="searchValue"
        :placeholder="placeholder"
        @input="handleInput"
      />
      <icono name="search" :size="20" class="barra-busqueda__icon" />
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import BaseInput from '../atoms/baseinput.vue';
import Icono from '../atoms/icono.vue';

const props = defineProps({
  modelValue: {
    type: String,
    default: ''
  },
  placeholder: {
    type: String,
    default: 'Buscar...'
  }
});

const emit = defineEmits(['update:modelValue']);

const searchValue = ref(props.modelValue);

watch(() => props.modelValue, (newValue) => {
  searchValue.value = newValue;
});

const handleInput = () => {
  emit('update:modelValue', searchValue.value);
};
</script>

<style>
.barra-busqueda {
  width: 100%;
}

.barra-busqueda__input-wrapper {
  position: relative;
  width: 100%;
}

.barra-busqueda__icon {
  position: absolute;
  right: 16px;
  top: 50%;
  transform: translateY(-50%);
  color: white;
  pointer-events: none;
  z-index: 10;
}

.barra-busqueda .base-input {
  background-color: var(--color-primary);
  border: none;
  color: white;
  border-radius: 25px;
  padding: 14px 50px 14px 20px;
  width: 100%;
  font-size: 16px;
}

.barra-busqueda .base-input::placeholder {
  color: rgba(255, 255, 255, 0.8);
}

.barra-busqueda .base-input:focus {
  outline: none;
  box-shadow: 0 0 0 2px rgba(47, 128, 237, 0.3);
}
</style>