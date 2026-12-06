document.addEventListener('DOMContentLoaded', () => {
    const mountEl = document.getElementById('vue-app');

    // Só inicializa o Vue se o container existir na página atual
    if (!mountEl) return;

    const { createApp, ref, computed } = Vue;

    createApp({
        setup() {
            // Exemplo reativo integrado com classes do Bootstrap 5
            const valor = ref(100);
            const parcelas = ref(3);

            const valorParcela = computed(() => {
                return (valor.value / parcelas.value).toLocaleString('pt-BR', {
                    style: 'currency',
                    currency: 'BRL'
                });
            });

            // Dados enviados do PHP do WordPress para o JS via wp_localize_script
            const siteNome = window.wpDadosProjeto?.siteNome || 'WordPress';

            return {
                valor,
                parcelas,
                valorParcela,
                siteNome
            };
        }
    }).mount('#vue-app');
});