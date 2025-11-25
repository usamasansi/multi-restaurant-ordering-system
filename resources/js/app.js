import "../css/app.css";
import "./bootstrap";
import vuetify from "./plugins/vuetify";
import axios from "axios";
import Toast from "vue-toastification";
import "vue-toastification/dist/index.css";

import { createInertiaApp } from "@inertiajs/vue3";
import { resolvePageComponent } from "laravel-vite-plugin/inertia-helpers";
import { createApp, h } from "vue";
import { ZiggyVue } from "../../vendor/tightenco/ziggy";

import { toast } from "vue3-toastify";
import "vue3-toastify/dist/index.css";
axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;
const appName = import.meta.env.VITE_APP_NAME || "Laravel";

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob("./Pages/**/*.vue", { eager: true })
        ),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(vuetify)
            .use(ZiggyVue)

            .use(Toast)
            .mount(el);
        vueApp.use(plugin);
        vueApp.component("Link", Link);
        vueApp.component("Head", Head);
        vueApp.mount(el);
    },
    progress: {
        color: "#4B5563",
    },
});
