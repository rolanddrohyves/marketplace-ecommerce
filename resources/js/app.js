document.addEventListener('DOMContentLoaded', () => {
	const notificationsToggle = document.getElementById('notifications-toggle');
	const notificationsPanel = document.getElementById('notifications-panel');
	const notificationsClose = document.getElementById('notifications-close');

	if (notificationsToggle && notificationsPanel) {
		const closeNotifications = () => {
			notificationsPanel.classList.add('hidden');
			notificationsToggle.setAttribute('aria-expanded', 'false');
		};

		const openNotifications = async () => {
			notificationsPanel.classList.remove('hidden');
			notificationsToggle.setAttribute('aria-expanded', 'true');

			const unreadCount = Number(notificationsToggle.dataset.unreadCount || '0');
			if (unreadCount <= 0) {
				return;
			}

			const url = notificationsToggle.dataset.markReadUrl;
			if (!url) {
				return;
			}

			try {
				const response = await fetch(url, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
						'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
						'Accept': 'application/json',
					},
					body: JSON.stringify({}),
				});

				if (!response.ok) {
					return;
				}

				const data = await response.json();
				const badge = document.getElementById('notifications-count');
				if (badge) {
					badge.textContent = String(data.count || 0);
					if ((data.count || 0) > 0) {
						badge.classList.remove('hidden');
					} else {
						badge.classList.add('hidden');
					}
				}
				notificationsToggle.dataset.unreadCount = String(data.count || 0);
			} catch (error) {
				console.error('Could not mark notifications as read', error);
			}
		};

		notificationsToggle.addEventListener('click', (event) => {
			event.stopPropagation();
			if (notificationsPanel.classList.contains('hidden')) {
				openNotifications();
			} else {
				closeNotifications();
			}
		});

		notificationsClose?.addEventListener('click', (event) => {
			event.stopPropagation();
			closeNotifications();
		});

		document.addEventListener('click', (event) => {
			if (!notificationsPanel.contains(event.target) && !notificationsToggle.contains(event.target)) {
				closeNotifications();
			}
		});
	}

	const toggle = document.getElementById('mobile-menu-toggle');
	const menu = document.getElementById('mobile-menu');

	if (!toggle || !menu) {
		return;
	}

	toggle.addEventListener('click', () => {
		const isOpen = toggle.getAttribute('aria-expanded') === 'true';

		toggle.setAttribute('aria-expanded', String(!isOpen));
		toggle.setAttribute('aria-label', isOpen ? 'Ouvrir le menu' : 'Fermer le menu');
		menu.toggleAttribute('x-cloak', isOpen);
	});
});
