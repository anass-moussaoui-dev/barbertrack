import { createApp, h, DefineComponent } from 'vue';

// Auto import all widget components
const widgetModules = import.meta.glob('./widgets/**/*.vue');

// Find all divs with data-vue-widget
document.querySelectorAll<HTMLElement>('[data-vue-widget]').forEach(async (el) => {
    const widgetName = el.dataset.vueWidget;
    if (!widgetName) return;

    // Find the corresponding Vue component
    const importPath = `./widgets/${widgetName}.vue`;
    const module = (await widgetModules[importPath]()) as { default: DefineComponent };
    if (!module?.default) return;

    createApp({
        render: () => h(module.default),
    }).mount(el);
});
