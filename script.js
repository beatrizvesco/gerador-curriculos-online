// Contadores globais para garantir IDs únicos nos campos dinâmicos
let experienciaCount = 1;
let formacaoCount = 1;

document.addEventListener('DOMContentLoaded', () => {
    
    // ========== FUNÇÕES UTILITÁRIAS ==========
    
    const utils = {
        // Configura contador de caracteres para textarea
        setupCharCounter: (textareaId, maxLength) => {
            const textarea = document.getElementById(textareaId);
            const contador = document.getElementById(textareaId + '-contador');
            
            if (textarea && contador) {
                const updateCount = () => {
                    const count = textarea.value.length;
                    contador.textContent = count;
                    contador.classList.toggle('text-danger', count > maxLength);
                };
                
                textarea.addEventListener('input', updateCount);
                updateCount();
            }
        },
        
        // Gerencia checkbox "Atual" desabilitando data fim
        handleAtualCheckbox: (checkboxId, fimInputId) => {
            const checkbox = document.getElementById(checkboxId);
            const fimInput = document.getElementById(fimInputId);
            
            if (checkbox && fimInput) {
                checkbox.addEventListener('change', (e) => {
                    fimInput.disabled = e.target.checked;
                    if (e.target.checked) fimInput.value = '';
                });
            }
        },
        
        // Calcula idade a partir da data de nascimento
        calculateAgeFromDOB: (dobString) => {
            if (!dobString) return '';
            const dob = new Date(dobString);
            if (isNaN(dob)) return '';
            
            const today = new Date();
            let age = today.getFullYear() - dob.getFullYear();
            const m = today.getMonth() - dob.getMonth();
            
            if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                age--;
            }
            
            return age >= 0 ? age : '';
        }
    };

    
    // ========== TEMPLATES HTML DINÂMICOS ==========
    
    const templates = {
        // Template para bloco de experiência profissional
        experiencia: (count) => `
            <div class="experiencia mb-3 p-3 border rounded bg-light position-relative">
                <button type="button" class="btn-close remove-item" data-type="experiencia" aria-label="Remover" style="position: absolute; top: 10px; right: 10px;"></button>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="cargo_${count}" class="form-label">Cargo/Função</label>
                        <input type="text" class="form-control" id="cargo_${count}" name="experiencias[${count}][cargo]" required>
                    </div>
                    <div class="col-md-6">
                        <label for="empresa_${count}" class="form-label">Nome da Empresa</label>
                        <input type="text" class="form-control" id="empresa_${count}" name="experiencias[${count}][empresa]" required>
                    </div>
                    <div class="col-md-3">
                        <label for="periodo_inicio_${count}" class="form-label">Data Início</label>
                        <input type="month" class="form-control" id="periodo_inicio_${count}" name="experiencias[${count}][periodo_inicio]" required>
                    </div>
                    <div class="col-md-3">
                        <label for="periodo_fim_${count}" class="form-label">Data Fim</label>
                        <input type="month" class="form-control" id="periodo_fim_${count}" name="experiencias[${count}][periodo_fim]">
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="atual_${count}" name="experiencias[${count}][atual]">
                            <label class="form-check-label" for="atual_${count}">Atual</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="atividades_${count}" class="form-label">Principais Atividades/Descrição</label>
                        <textarea class="form-control" id="atividades_${count}" name="experiencias[${count}][atividades]" rows="3" maxlength="500" required></textarea>
                        <div class="form-text">Liste suas principais responsabilidades e conquistas.</div>
                        <div class="text-muted small mt-1"><span id="atividades_${count}-contador">0</span>/500 caracteres</div>
                    </div>
                </div>
            </div>`,

        // Template para bloco de formação acadêmica
        formacao: (count) => `
            <div class="formacao mb-3 p-3 border rounded bg-light position-relative">
                <button type="button" class="btn-close remove-item" data-type="formacao" aria-label="Remover" style="position: absolute; top: 10px; right: 10px;"></button>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="curso_${count}" class="form-label">Curso</label>
                        <input type="text" class="form-control form-control-lg" id="curso_${count}" name="formacoes[${count}][curso]" required>
                    </div>
                    <div class="col-md-6">
                        <label for="instituicao_${count}" class="form-label">Instituição</label>
                        <input type="text" class="form-control form-control-lg" id="instituicao_${count}" name="formacoes[${count}][instituicao]" required>
                    </div>
                    <div class="col-md-6">
                        <label for="status_${count}" class="form-label">Status</label>
                        <select class="form-select form-select-lg" id="status_${count}" name="formacoes[${count}][status]" required>
                            <option value="Concluido">Concluído</option>
                            <option value="Em Andamento">Em Andamento</option>
                            <option value="Interrompido">Interrompido</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="anoConclusao_${count}" class="form-label">Ano de Conclusão</label>
                        <input type="number" class="form-control form-control-lg" id="anoConclusao_${count}" 
                               name="formacoes[${count}][anoConclusao]" placeholder="Ex: 2024" 
                               min="1900" max="2050" step="1" inputmode="numeric">
                        <div class="form-text">Insira apenas o ano.</div>
                    </div>
                </div>
            </div>`
    };

    
    // ========== INICIALIZAÇÃO ==========
    
    // Configura contadores de caracteres para campos pré-existentes
    utils.setupCharCounter('resumo', 300);
    utils.setupCharCounter('atividades_1', 500);
    utils.handleAtualCheckbox('atual_1', 'periodo_fim_1');

    
    // ========== CÁLCULO AUTOMÁTICO DE IDADE ==========
    
    const dataNascInput = document.getElementById('dataNasc');
    const idadeInput = document.getElementById('idade');
    
    if (dataNascInput && idadeInput) {
        const updateAge = () => {
            const idade = utils.calculateAgeFromDOB(dataNascInput.value);
            idadeInput.value = idade;
        };
        
        dataNascInput.addEventListener('change', updateAge);
        dataNascInput.addEventListener('input', updateAge);
        updateAge();
    }

    
    // ========== ADICIONAR/REMOVER ITENS DINÂMICOS ==========
    
    // Configura adição e remoção de blocos dinâmicos
    function setupItemAddition(btnId, containerId, templateType, counterVar, setupCallback) {
        const addBtn = document.getElementById(btnId);
        const container = document.getElementById(containerId);
        
        if (!addBtn || !container) return;

        addBtn.addEventListener('click', () => {
            const count = window[counterVar]++;
            container.insertAdjacentHTML('beforeend', templates[templateType](count));
            if (setupCallback) setupCallback(count);
        });

        container.addEventListener('click', (event) => {
            if (event.target.classList.contains('remove-item')) {
                const itemDiv = event.target.closest(`.${templateType}`);
                if (itemDiv) itemDiv.remove();
            }
        });
    }

    setupItemAddition('addExperiencia', 'experienciaContainer', 'experiencia', 'experienciaCount', 
        count => {
            utils.setupCharCounter(`atividades_${count}`, 500);
            utils.handleAtualCheckbox(`atual_${count}`, `periodo_fim_${count}`);
        }
    );
    
    setupItemAddition('addFormacao', 'formacaoContainer', 'formacao', 'formacaoCount');
});