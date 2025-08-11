window.Echo.private('appel.' + window.Laravel.userId)
    .listen('AppelSignalEvent', (e) => {
        console.log('Appel entrant de', e.fromUserId, e.signalData);
        // Ici tu peux afficher une notification visuelle + sonore + bouton pour accepter/refuser

        // Exemple simple : alert
        if (confirm(`Appel entrant de l'utilisateur ${e.fromUserId}. Accepter ?`)) {
            // Accepter l’appel, lancer la logique WebRTC etc.
            startCall(e.signalData);
        } else {
            // Refuser l’appel
            console.log('Appel refusé');
        }
    });
