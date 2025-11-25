<!--
  Componente Átomo: Botón
  
  Descripción:
  Botón reutilizable con diferentes variantes visuales y tamaños. Usa slots para permitir contenido personalizado.
  
  Props:
  - type: Tipo de botón HTML (button).
  - variant: Estilo del botón (primary, secondary, icon) - por defecto 'primary'.
  - size: Tamaño del botón (small, medium, large) - por defecto 'medium'.
  
  Eventos:
  - click: Emitido cuando el usuario hace clic en el botón.
  
  Uso:
  <boton variant="primary" @click="hacerAlgo">Guardar</boton>
  <boton variant="icon"><icono name="star" /></boton>
-->
<template>
  <button 
    :type="type"
    :class="buttonClasses"
    @click="$emit('click', $event)"
    class="base-button"
  >
    <slot></slot>
  </button>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  type: {
    type: String,
    default: 'boton'
  },
  variant: {
    type: String,
    default: 'primary',
    validator: (value) => ['primary', 'secondary', 'icon'].includes(value)
  },
  size: {
    type: String,
    default: 'medium',
    validator: (value) => ['small', 'medium', 'large'].includes(value)
  }
});

defineEmits(['click']);

const buttonClasses = computed(() => {
  return {
    [`boton-${props.variant}`]: true,
    [`boton-${props.size}`]: true
  };
});
</script>

<style>
.boton {
  display: inline-flex;
  align-items: center;
  justify-content: center;
 
  border-radius: 8px;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.3s ease;
  outline: none;
}

.boton:active {
  transform: scale(0.95);
   border-radius: 8px;
}

.boton-primary {
  background: var(--color-primary);
  color: var(--color-background);
  border-radius: 8px;
}

.boton-primary:hover {
  background: #1E5FBF;
  box-shadow: 0 4px 12px rgba(47, 128, 237, 0.4);
}

.boton-secondary {
  background-color: var(--color-background-alt);
  color: var(--color-secondary);
 
    border-radius: 8px;
}

.boton-secondary:hover {
  background-color: var(--color-secondary);
  color: var(--color-background);
}

.boton-danger {
  background-color: var(--color-error);
  color: var(--color-background);
  border-radius: 8px;
}

.boton-danger:hover {
  background-color: #b12828;
  color: var(--color-background);
}

.boton-icon {
  background-color: transparent;
  color: var(--color-score);
  border-radius: 50%;
  border: none;
  padding: 12px;
}

.boton-icon:hover {
  background-color: var(--color-background-alt);
}

.boton-small {
  padding: 8px 16px;
  font-size: 12px;
}

.boton-medium {
  padding: 12px 24px;
  font-size: 14px;
}

.boton-large {
  padding: 16px 32px;
  font-size: 16px;
}

.boton-icon.boton-small {
  padding: 8px;
}

.boton-icon.boton-medium {
  padding: 12px;
}

.boton-icon.boton-large {
  padding: 16px;
}
</style>