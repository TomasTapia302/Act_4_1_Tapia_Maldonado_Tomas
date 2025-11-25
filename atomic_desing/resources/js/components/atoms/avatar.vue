<!--
  Componente Átomo: Avatar
  
  Descripción:
  Muestra una imagen de perfil circular. Si no hay imagen (src).
  
  Props:
  - src: URL de la imagen del avatar.
  - alt: Texto alternativo para la imagen.
  
  
  Uso:
  <base-avatar :src="usuario.foto" :name="usuario.nombre" />
  <base-avatar :name="'Juan Pérez'" /> 
-->
<template>
  <div class="base-avatar">
    <img v-if="src" :src="src" :alt="alt" />
  </div>
</template>

<script setup>
defineProps({
  src: String,
  alt: String
});
</script>


<style scoped>
.base-avatar {
  width: 60px;
  height: 60px;
  min-width: 60px;
  min-height: 60px;
  background-color: var(--color-primary);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  flex-shrink: 0;
}

.base-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.base-avatar span {
  font-size: 20px;
  font-weight: 600;
  color: var(--color-background);
}
</style>