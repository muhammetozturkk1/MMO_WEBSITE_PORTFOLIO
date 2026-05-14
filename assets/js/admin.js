const dashboardProjectList = document.getElementById('adminProjectList');
const dashboardMessageList = document.getElementById('adminMessageList');
const projectForm = document.getElementById('projectForm');
const projectFormStatus = document.getElementById('projectFormStatus');
const csrfToken = document.querySelector('input[name="csrf_token"]')?.value || '';

if (projectForm) {
    const fields = {
        id: document.getElementById('projectId'),
        currentImage: document.getElementById('projectCurrentImage'),
        title: document.getElementById('projectTitle'),
        description: document.getElementById('projectDescription'),
        technologies: document.getElementById('projectTechnologies'),
        githubLink: document.getElementById('projectGithub'),
        demoLink: document.getElementById('projectDemo'),
        image: document.getElementById('projectImage'),
    };
    const imagePreview = document.getElementById('adminImagePreview');
    const imagePreviewImage = document.getElementById('adminImagePreviewImage');

    const setProjectPreview = (src = '', alt = 'Project preview') => {
        if (!imagePreview || !imagePreviewImage || !src) {
            imagePreview?.classList.add('hidden');
            if (imagePreviewImage) {
                imagePreviewImage.src = '';
                imagePreviewImage.alt = alt;
            }
            return;
        }

        imagePreviewImage.src = src;
        imagePreviewImage.alt = alt;
        imagePreview.classList.remove('hidden');
    };

    const resetProjectForm = () => {
        projectForm.reset();
        fields.id.value = '';
        fields.currentImage.value = '';
        projectFormStatus.textContent = '';
        setProjectPreview();
        const submitButton = document.getElementById('projectSubmitButton');
        if (submitButton) {
            submitButton.textContent = 'Save Project';
        }
    };

    const renderDashboard = async () => {
        try {
            const response = await fetch(buildUrl('/ajax/dashboard_data.php'));
            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Failed to load dashboard data.');
            }

            document.getElementById('dashboardProjectTotal').textContent = String(data.stats.totalProjects ?? 0);
            document.getElementById('dashboardMessageTotal').textContent = String(data.stats.totalMessages ?? 0);

            dashboardProjectList.innerHTML = (data.projects || []).map((project) => `
                <article class="admin-project-card">
                    <div>
                        <h3>${escapeHtml(project.title)}</h3>
                        <small class="admin-project-tech">${escapeHtml(project.technologies || '')}</small>
                        <p>${escapeHtml(project.description)}</p>
                    </div>
                    <div class="admin-project-actions">
                        <button type="button" class="btn btn-secondary btn-small admin-edit-project" data-id="${project.id}">Edit</button>
                        <button type="button" class="btn btn-danger btn-small admin-delete-project" data-id="${project.id}">Delete</button>
                    </div>
                </article>
            `).join('');

            if ((data.messages || []).length === 0) {
                dashboardMessageList.innerHTML = '<p class="empty-copy">No messages yet.</p>';
            } else {
                dashboardMessageList.innerHTML = data.messages.map((message) => `
                    <article class="message-card">
                        <div class="message-topline">
                            <strong>${escapeHtml(message.subject)}</strong>
                            <span>${escapeHtml(new Date(message.created_at).toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' }))}</span>
                        </div>
                        <p>${escapeHtml(message.message)}</p>
                        <small>${escapeHtml(message.name)} | ${escapeHtml(message.email)}</small>
                    </article>
                `).join('');
            }
        } catch (error) {
            window.showNotification?.('Dashboard data could not be loaded.', 'error');
        }
    };

    const loadProject = async (id) => {
        try {
            const response = await fetch(buildUrl(`/ajax/project_get.php?id=${id}`));
            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Project could not be loaded.');
            }

            const { project } = data;
            fields.id.value = project.id;
            fields.currentImage.value = project.image || '';
            fields.title.value = project.title || '';
            fields.description.value = project.description || '';
            fields.technologies.value = project.technologies || '';
            fields.githubLink.value = project.github_link || '';
            fields.demoLink.value = project.demo_link || '';
            const previewSrc = project.image_url || (project.image ? buildUrl(project.image) : '');
            setProjectPreview(previewSrc, `${project.title} preview`);

            const submitButton = document.getElementById('projectSubmitButton');
            if (submitButton) {
                submitButton.textContent = 'Update Project';
            }

            projectForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (error) {
            window.showNotification?.(error.message || 'Project could not be loaded.', 'error');
        }
    };

    const deleteProject = async (id) => {
        if (!window.confirm('Delete this project?')) {
            return;
        }

        try {
            const formData = new FormData();
            formData.append('id', id);
            formData.append('csrf_token', csrfToken);

            const response = await fetch(buildUrl('/ajax/project_delete.php'), {
                method: 'POST',
                body: formData,
            });

            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Project could not be deleted.');
            }

            window.showNotification?.(data.message, 'success');
            await renderDashboard();
            resetProjectForm();
        } catch (error) {
            window.showNotification?.(error.message || 'Project could not be deleted.', 'error');
        }
    };

    projectForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        projectFormStatus.textContent = 'Saving project...';

        try {
            const response = await fetch(buildUrl('/ajax/project_save.php'), {
                method: 'POST',
                body: new FormData(projectForm),
            });
            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Project could not be saved.');
            }

            projectFormStatus.textContent = data.message;
            window.showNotification?.(data.message, 'success');
            await renderDashboard();
            resetProjectForm();
        } catch (error) {
            projectFormStatus.textContent = error.message || 'Project could not be saved.';
            window.showNotification?.(projectFormStatus.textContent, 'error');
        }
    });

    dashboardProjectList?.addEventListener('click', (event) => {
        const editButton = event.target.closest('.admin-edit-project');
        const deleteButton = event.target.closest('.admin-delete-project');

        if (editButton) {
            loadProject(editButton.dataset.id);
        }

        if (deleteButton) {
            deleteProject(deleteButton.dataset.id);
        }
    });

    document.getElementById('resetProjectForm')?.addEventListener('click', resetProjectForm);
    fields.image?.addEventListener('change', () => {
        const file = fields.image.files?.[0];
        if (!file) {
            if (fields.currentImage.value) {
                setProjectPreview(buildUrl(fields.currentImage.value), 'Project preview');
            } else {
                setProjectPreview();
            }
            return;
        }

        setProjectPreview(URL.createObjectURL(file), 'Selected project image preview');
    });

    renderDashboard();
}
