<!--
  Componente Molécula: Modal de Tutor
  
  Descripción:
  Ventana modal superpuesta que muestra información detallada de un tutor. Incluye overlay oscuro,
  avatar, nombre, departamento, calificación, descripción y botones de acción. Se cierra al hacer
  clic fuera del contenido o en el botón de cerrar.
  
  Props:
  - tutor: Objeto con datos completos del tutor {name, department_name, favorite, input_description, etc.}
  
  Eventos:
  - close: Emitido al cerrar el modal ,actualmente ambos botones cierran el modal.
  
  
  Uso:
  <modaltutor v-if="mostrarModal" :tutor="tutorSeleccionado" @close="mostrarModal = false" />
-->
<template>
  <div class="modal-overlay" @click.self="$emit('close')">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Información del Tutor</h2>
      </div>

      <div class="modal-body">
        <base-avatar :name="tutor.name" />
        
        <div class="tutor-info">
          <h3>{{ tutor.name }}</h3>
          <p>{{ tutor.department_name }}</p>
        </div>

        <boton @click="toggleFavorite" variant="icon">
          <icono :name="isFavorite ? 'star' : 'star-outline'" :size="24" />
        </boton>
      </div>
      <div class="modal-body"> 
        <base-input type="text" placeholder="Cuéntanos tu experiencia con el tutor" />
      </div>
     
      <div class="modal-actions">
        <boton variant="secondary" @click="$emit('close')">borrar</boton>
        <boton  @click="$emit('close')">guardar</boton>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import BaseAvatar from '../atoms/avatar.vue';
import Icono from '../atoms/icono.vue';
import Boton from '../atoms/boton.vue';
import BaseInput from '../atoms/baseinput.vue';

defineProps({
  tutor: Object
});

const emit = defineEmits(['close']);

const isFavorite = ref(false);

const toggleFavorite = () => {
  isFavorite.value = !isFavorite.value;
};

const handleDelete = () => {
  
  emit('close');
};
</script>

<style scoped>
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  border-radius: 16px;
  padding: 24px;
  max-width: 400px;
  width: 90%;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);

}

.modal-header h2 {
  text-align: center;
  margin: 0 0 20px 0;
  font-size: 20px;
}

.modal-body {
  display: flex;
  align-items: center;
  gap: 16px;
  margin-bottom: 16px;
}

.tutor-info {
  flex: 1;
}

.tutor-info h3 {
  margin: 0;
  font-size: 18px;
  font-weight: 600;
}

.tutor-info p {
  margin: 4px 0 0 0;
  color: #666;
  font-size: 14px;
}

.rating {
  display: flex;
  align-items: center;
  gap: 4px;
  margin-bottom: 16px;
  color: #FFD700;
}

.rating span {
  margin-left: 8px;
  font-weight: 600;
  color: #333;
}

.description {
  color: #666;
  font-size: 14px;
  line-height: 1.5;
  margin-bottom: 24px;
}

.modal-actions {
  display: flex;
  gap: 12px;
  justify-content: flex-end;
}
</style>