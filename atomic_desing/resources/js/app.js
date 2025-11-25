import './bootstrap';
import { createApp } from 'vue';


import Icono from './components/atoms/icono.vue';
import BaseInput from './components/atoms/baseinput.vue';
import Boton from './components/atoms/boton.vue';
import BaseAvatar from './components/atoms/avatar.vue';
import BarraBusqueda from './components/molecules/BarraBusqueda.vue';
import filtroDrop from './components/molecules/filtro-drop.vue';
import cardtutor from './components/molecules/cardtutor.vue';
import lista_tutores from './components/organisms/lista_tutores.vue';
import paginaBusqueda from './components/organisms/pagina-busqueda.vue';
const app = createApp({});

app.component('icono', Icono);
app.component('baseinput', BaseInput);
app.component('boton', Boton);
app.component('base-avatar', BaseAvatar);
app.component('barra-busqueda', BarraBusqueda);
app.component('filtro-dropdown', filtroDrop);
app.component('card-tutor', cardtutor);
app.component('lista-tutores', lista_tutores);
app.component('pagina-busqueda', paginaBusqueda);

app.mount('#app');
