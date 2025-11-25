<!--
  Componente Organismo: Página de Búsqueda
  
  Descripción:
  Página completa de la aplicación que integra todos los componentes. Incluye header, barra de búsqueda,
  filtro de departamentos, lista de tutores y footer. Maneja la lógica de búsqueda y filtrado,
  obteniendo datos de la API de Laravel mediante axios.
  
  Funcionalidad:
  - Carga departamentos desde /api/departments al iniciar.
  - Carga tutores desde /api/tutors con filtros.
  - Reacciona a cambios en búsqueda y departamentos.
  - Maneja estado de búsqueda (searchQuery) y filtro (selectedDepartment)
  
  Estado:
  - searchQuery: Texto de búsqueda
  - selectedDepartment: Departamento seleccionado para filtrar.
  - departments: Lista de departamentos. 
  - tutors: Lista de tutores filtrados.
  
  Uso:
  <pagina-busqueda /> (Componente raíz de la aplicación)
-->
<template>
      <header class="header">
      <icono name="menu"  />
      <h1>TutorApp</h1>
    </header>
  <div class="pagina-busqueda">
  

    <main class="main">
      <barra-busqueda 
        v-model="searchQuery"
        placeholder="Buscar tutor..."
      />
      
      <filtro-dropdown
        v-model="selectedDepartment"
        :options="departmentOptions"
        placeholder="Todos los departamentos"
      />

        <div></div>
      <lista-tutores :tutors="tutors" />
    </main>

    
  </div>
  <footer class="footer">
      <button>
        <icono name="home"  />
      </button>
    </footer>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import axios from 'axios';
import BarraBusqueda from '../molecules/BarraBusqueda.vue';
import FiltroDropdown from '../molecules/filtro-drop.vue';
import ListaTutores from './lista_tutores.vue';
import Icono from '../atoms/icono.vue';

const searchQuery = ref('');
const selectedDepartment = ref('');
const departments = ref([]);
const tutors = ref([]);

const departmentOptions = computed(() => {
  return [
    { label: 'Todos', value: '' },
    ...departments.value.map(dept => ({
      label: dept.name,
      value: dept.name
    }))
  ];
});

const fetchDepartments = async () => {
  const response = await axios.get('/api/departments');
  departments.value = response.data.data;
};

const fetchTutors = async () => {
  const params = {
    search: searchQuery.value,
    department: selectedDepartment.value
  };
  const response = await axios.get('/api/tutors', { params });
  tutors.value = response.data.data;
};

watch([searchQuery, selectedDepartment], () => {
  fetchTutors();
});

onMounted(() => {
  fetchDepartments();
  fetchTutors();
});
</script>

<style>
.pagina-busqueda {
  display: flex;
  flex-direction: column;
  min-height: max-content;
  max-width: max-content;
  margin: 0 auto;
  background: white;
}

.header {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 30px 20px;
  background: var(--color-primary);
  color: white;
}

.header h1 {
  flex: 1;
  margin: 0;
}

.main {
  flex: 1;
  padding: 20px;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.footer {
  display: flex;
  justify-content: center;
padding: 20px 0px;
  background: var(--color-primary);
}

.footer button {
  background: none;
  border: none;
  color: white;
  cursor: pointer;
  padding: 12px 24px;
}
</style>