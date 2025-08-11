<x-layouts.app>
    <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
     <div class="w-auto">
        {{-- Titre --}}
        <div class="flex flex-col md:flex-row justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800 m-4 md:mb-0">📊 Tableau de bord</h1>
        </div>

        {{-- Statistiques --}}
        <div class="grid grid-cols-1 md:grid-cols-1 lg:grid-cols-2 my-6 gap-3">
            <div class="grid grid-cols-3 my-6 gap-3">
                <div class="bg-white rounded-xl p-6 shadow border-l-4 border-blue-500">
                    <h2 class="text-sm font-medium text-gray-500">Total enfants</h2>
                    <p class="mt-2 text-3xl font-bold text-blue-600">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow border-l-4 border-green-500">
                    <h2 class="text-sm font-medium text-gray-500">Garçons</h2>
                    <p class="mt-2 text-3xl font-bold text-green-600">{{ $stats['M'] }}</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow border-l-4 border-pink-500">
                    <h2 class="text-sm font-medium text-gray-500">Filles</h2>
                    <p class="mt-2 text-3xl font-bold text-pink-600">{{ $stats['F'] }}</p>
                </div>
            </div>
        </div>

        {{-- 🔸 Graphique en histogramme --}}
        <div class="bg-white rounded-xl shadow p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">📊 Histogramme global</h2>
            <canvas id="enfantsChart" height="100"></canvas>
        </div>

        {{-- 🔸 Graphiques circulaires --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 my-8">
            <div class="bg-white rounded-xl shadow p-4">
                <h3 class="text-lg font-bold text-gray-700 mb-2 text-center">👦 Par Sexe</h3>
                <canvas id="chartSexe" height="200"></canvas>
            </div>
            <div class="bg-white rounded-xl shadow p-4">
                <h3 class="text-lg font-bold text-gray-700 mb-2 text-center">🏷️ Par Catégorie</h3>
                <canvas id="chartCategorie" height="200"></canvas>
            </div>
            <div class="bg-white rounded-xl shadow p-4">
                <h3 class="text-lg font-bold text-gray-700 mb-2 text-center">🎓 Par Classe</h3>
                <canvas id="chartClasse" height="200"></canvas>
            </div>
        </div>

      
    </div>

    {{-- 📦 Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- 📈 Script des graphiques --}}
    <script>
        // Données injectées depuis Laravel
        const labelsClasse = {!! json_encode(array_keys($graphData['parClasse'])) !!};
        const dataClasse = {!! json_encode(array_values($graphData['parClasse'])) !!};

        const labelsCategorie = {!! json_encode(array_keys($graphData['parCategorie'])) !!};
        const dataCategorie = {!! json_encode(array_values($graphData['parCategorie'])) !!};

        const labelsSexe = {!! json_encode(array_keys($graphData['parSexe'])) !!};
        const dataSexe = {!! json_encode(array_values($graphData['parSexe'])) !!};

        // Graphique en histogramme combiné
        const ctx = document.getElementById('enfantsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labelsClasse.concat(labelsCategorie).concat(labelsSexe),
                datasets: [
                    {
                        label: 'Par Classe',
                        data: dataClasse.concat(Array(labelsCategorie.length + labelsSexe.length).fill(null)),
                        backgroundColor: 'rgba(59, 130, 246, 0.7)',
                    },
                    {
                        label: 'Par Catégorie',
                        data: Array(labelsClasse.length).fill(null).concat(dataCategorie).concat(Array(labelsSexe.length).fill(null)),
                        backgroundColor: 'rgba(34, 197, 94, 0.7)',
                    },
                    {
                        label: 'Par Sexe',
                        data: Array(labelsClasse.length + labelsCategorie.length).fill(null).concat(dataSexe),
                        backgroundColor: 'rgba(236, 72, 153, 0.7)',
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: { mode: 'index' },
                plugins: {
                    legend: { position: 'top' },
                    title: {
                        display: true,
                        text: 'Répartition des enfants',
                        font: { size: 18 }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Nombre d’enfants' }
                    }
                }
            }
        });

        // Graphique circulaire générique
        const renderPie = (ctxId, data, colors) => {
            new Chart(document.getElementById(ctxId), {
                type: 'pie',
                data: {
                    labels: Object.keys(data),
                    datasets: [{
                        data: Object.values(data),
                        backgroundColor: colors,
                        borderColor: '#fff',
                        borderWidth: 2,
                        hoverOffset: 10,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: '#374151' }
                        }
                    }
                }
            });
        };

        // Couleurs
        const colorsSexe = ['#60A5FA', '#F472B6', '#FBBF24'];
        const colorsCategorie = ['#4ADE80', '#FACC15', '#38BDF8', '#C084FC', '#F97316'];
        const colorsClasse = ['#A78BFA', '#34D399', '#F87171', '#FDBA74', '#818CF8'];

        // Créer les 3 graphiques circulaires
        renderPie('chartSexe', {!! json_encode($graphData['parSexe']) !!}, colorsSexe);
        renderPie('chartCategorie', {!! json_encode($graphData['parCategorie']) !!}, colorsCategorie);
        renderPie('chartClasse', {!! json_encode($graphData['parClasse']) !!}, colorsClasse);
    </script>
</x-layouts.app>
