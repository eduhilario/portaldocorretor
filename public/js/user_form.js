document.addEventListener('DOMContentLoaded', function () {

    const imobiliariaSelect = document.getElementById('imobiliaria_id');
    const gerenteSelect = document.getElementById('gerente_id');

    if (!imobiliariaSelect || !gerenteSelect) {
        return; // Sai se os elementos não existirem na página
    }

    // Evento: Quando o valor de "Imobiliária" mudar
    imobiliariaSelect.addEventListener('change', function () {

        const imobiliariaId = this.value;
        gerenteSelect.disabled = true; // Desabilita enquanto carrega
        gerenteSelect.innerHTML = '<option value="">Carregando...</option>';

        if (!imobiliariaId) {
            gerenteSelect.innerHTML = '<option value="">Selecione uma imobiliária primeiro</option>';
            return;
        }

        // Faz a chamada de API (Fetch)
        // A base '/corretor/' vem do nosso symlink
        fetch(`/corretor/api/gerentes?imobiliaria_id=${imobiliariaId}`)
            .then(response => response.json())
            .then(data => {

                gerenteSelect.disabled = false;
                gerenteSelect.innerHTML = '<option value="">Selecione um gerente (opcional)</option>';

                if (data.length === 0) {
                    gerenteSelect.innerHTML = '<option value="">Nenhum gerente encontrado</option>';
                }

                // Preenche o select de gerentes com os dados da API
                data.forEach(gerente => {
                    const option = document.createElement('option');
                    option.value = gerente.id;
                    option.textContent = gerente.nome_completo;
                    gerenteSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Erro ao buscar gerentes:', error);
                gerenteSelect.innerHTML = '<option value="">Erro ao carregar</option>';
            });
    });

    const phoneInput = document.getElementById('telefone');

    if (phoneInput) {
        const phoneMask = IMask(phoneInput, {
            // A máscara: +00 (00) 00000-0000
            // O 0 é um placeholder para um dígito
            mask: '+00 (00) 00000-0000',
            // lazy: false significa que o placeholder aparece mesmo vazio
            // mas como já temos o value="+55", ele já vai formatar
        });
    }
});