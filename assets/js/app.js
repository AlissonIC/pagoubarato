document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('#productSearch');

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            filterProducts(searchInput.value);
        });
    }

    const buildMain = document.querySelector('[data-build-page]');
    if (buildMain) {
        setupBuildPage();
    }
});

function filterProducts(query) {
    const normalized = query.trim().toLowerCase();
    const cards = document.querySelectorAll('.product-card');

    cards.forEach(card => {
        const text = (card.getAttribute('data-name') || '').toLowerCase();
        card.style.display = normalized === '' || text.includes(normalized) ? '' : 'none';
    });
}

function setupBuildPage() {
    const startBtn = document.getElementById('startBuild');
    const progressValue = document.getElementById('progressValue');
    const progressPercent = document.getElementById('progressPercent');
    const progressCount = document.getElementById('progressCount');
    const progressLog = document.getElementById('progressLog');
    const buildResult = document.getElementById('buildResult');
    const buildLink = document.getElementById('buildLink');

    if (!startBtn) {
        return;
    }

    startBtn.addEventListener('click', () => {
        startBtn.disabled = true;
        startBtn.textContent = 'Processando...';
        progressLog.innerHTML = '';
        buildResult.classList.add('hidden');
        runBuildStep(0);
    });

    function runBuildStep(offset) {
        fetch(`/build.php?action=step&offset=${offset}&limit=4`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(data => {
                const percent = data.percent ?? 0;
                const processed = data.processed ?? 0;
                const total = data.total ?? 0;

                progressValue.style.width = `${percent}%`;
                progressPercent.textContent = `${percent}%`;
                progressCount.textContent = `${processed} / ${total}`;
                progressLog.innerHTML = `Processados ${processed} de ${total} produtos...`;

                if (data.completed) {
                    startBtn.textContent = 'Concluído';
                    buildResult.classList.remove('hidden');
                    if (data.staticFile) {
                        buildLink.href = data.staticFile;
                    }
                    progressLog.innerHTML = 'Arquivos gerados com sucesso.';
                } else {
                    setTimeout(() => {
                        runBuildStep(data.nextOffset ?? processed);
                    }, 500);
                }
            })
            .catch(() => {
                progressLog.innerHTML = 'Ocorreu um erro durante a geração.';
                startBtn.disabled = false;
                startBtn.textContent = 'Tentar novamente';
            });
    }
}
