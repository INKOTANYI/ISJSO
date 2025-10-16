import { createApp, h } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import App from './pages/App.vue';
import routes from './router';
import '../css/app.css';

const router = createRouter({
  history: createWebHistory('/app/'),
  routes,
  scrollBehavior() {
    return { top: 0 };
  },
});

const app = createApp({
  render: () => h(App),
});

app.use(router);
app.mount('#spa-root');
