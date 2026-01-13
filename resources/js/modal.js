document.addEventListener('DOMContentLoaded', function () {
    // 1. Get team data from HTML
    const teamDataElement = document.getElementById('team-data');
    if (!teamDataElement) return;

    const teamData = JSON.parse(teamDataElement.dataset.team);

    // 2. Get modal elements
    const modal = document.getElementById('teamModal');
    const closeModalBtn = document.getElementById('closeModal');

    if (!modal) return;

    // 3. Attach click listeners to all team cards
    document.querySelectorAll('.team-card').forEach((card) => {
        card.addEventListener('click', () => {
            const index = card.dataset.memberIndex;
            const member = teamData[index];

            // Populate modal content
            document.getElementById('modalImage').src = `${member.image}`;
            document.getElementById('modalName').textContent = member.name;
            document.getElementById('modalRole').textContent = member.role;
            document.getElementById('modalBio').textContent = member.bio;

            // Clear and fill credentials
            const credsContainer = document.getElementById('modalCredentials');
            credsContainer.innerHTML = '';
            member.credentials.forEach((cred) => {
                const span = document.createElement('span');
                span.className =
                    'bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full';
                span.textContent = cred;
                credsContainer.appendChild(span);
            });

            // Open modal
            modal.showModal();
        });
    });

    // 4. Close modal
    closeModalBtn?.addEventListener('click', () => modal.close());

    // Optional: close when clicking backdrop
    modal.addEventListener('click', (e) => {
        const dialogDimensions = modal.getBoundingClientRect();
        if (
            e.clientX < dialogDimensions.left ||
            e.clientX > dialogDimensions.right ||
            e.clientY < dialogDimensions.top ||
            e.clientY > dialogDimensions.bottom
        ) {
            modal.close();
        }
    });
});

// MODAL PORTFOLIO
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('pdfModal');
    const closeModalBtn = document.getElementById('closePdfModal');
    const pdfViewer = document.getElementById('pdfViewer');
    const pdfTitle = document.getElementById('pdfModalTitle');
    const pdfDownloadBtn = document.getElementById('pdfDownloadBtn');

    // Safety check
    if (!modal || !closeModalBtn) return;

    // Close modal function
    function closeModal() {
        modal.close();
        pdfViewer.src = ''; // Stop PDF loading
    }

    // Close on X button click
    closeModalBtn.addEventListener('click', closeModal);

    // Close on backdrop click
    modal.addEventListener('click', (e) => {
        const dialogDimensions = modal.getBoundingClientRect();
        if (
            e.clientX < dialogDimensions.left ||
            e.clientX > dialogDimensions.right ||
            e.clientY < dialogDimensions.top ||
            e.clientY > dialogDimensions.bottom
        ) {
            closeModal();
        }
    });

    // Handle all portfolio card clicks
    document.querySelectorAll('.portfolio-card').forEach((card) => {
        card.addEventListener('click', (e) => {
            e.preventDefault();

            // Get data from clicked card
            const pdfUrl = card.dataset.pdf;
            const title = card.dataset.title;

            // Update modal content
            pdfViewer.src = pdfUrl;
            pdfTitle.textContent = title;
            pdfDownloadBtn.href = pdfUrl;

            // Show modal
            modal.showModal();
        });
    });
});
