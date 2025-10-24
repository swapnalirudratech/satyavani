<style>
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        .transition-transform {
            transition: transform 0.5s ease-out;
        }
    </style>

    <div class="bg-gray-100 min-h-screen flex items-center justify-center">
        <div class="container mx-auto px-4 py-12">
            <h2 class="text-4xl font-bold text-center mb-8 fade-in">The 3P Bottom Line</h2>
            <p class="text-xl text-gray-600 text-center mb-12 max-w-3xl mx-auto fade-in">
                Explore the triple bottom line: Profit, People, and Planet. These three pillars form the foundation of
                sustainable and responsible business practices.
            </p>

           <div class="flex">
           <div class="relative  w-72 h-72 mx-auto mb-12">
                <div id="rotatingCircle"
                    class="absolute inset-0 border-4 border-gray-300 rounded-full transition-transform"></div>

                <div id="profitCircle"
                    class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-24 h-24 bg-blue-500 rounded-full flex items-center justify-center cursor-pointer transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

                <div id="peopleCircle"
                    class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-24 h-24 bg-green-500 rounded-full flex items-center justify-center cursor-pointer transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>

                <div id="planetCircle"
                    class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-24 h-24 bg-yellow-500 rounded-full flex items-center justify-center cursor-pointer transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <div id="infoCard" class="bg-white shadow-xl rounded-lg p-6 max-w-2xl mx-auto fade-in">
                <h3 id="infoTitle" class="text-2xl font-bold text-gray-900 mb-4">Select a P</h3>
                <p id="infoDescription" class="text-gray-600">
                    Click on one of the circles above to learn more about each aspect of the 3P Bottom Line.
                </p>
            </div>
           </div>
        </div>

        <script>
            const pData = [
                {
                    id: 'profitCircle',
                    title: 'Profit',
                    description: 'In a capitalist economy, a firm\'s success heavily depends on its financial performance. Strategic planning initiatives and key business decisions are generally designed to maximize profits while reducing costs and mitigating risk.'
                },
                {
                    id: 'peopleCircle',
                    title: 'People',
                    description: 'The second component highlights a business\'s societal impact. It\'s important to distinguish between shareholders and stakeholders. Traditionally, businesses have favored shareholder value, but the focus is shifting towards creating value for all stakeholders.'
                },
                {
                    id: 'planetCircle',
                    title: 'Planet',
                    description: 'The final component is concerned with making a positive impact on the planet. Since the Industrial Revolution, large corporations have contributed significantly to pollution. This aspect focuses on reducing environmental impact and promoting sustainability.'
                },
            ];

            let activeIndex = -1;
            const rotatingCircle = document.getElementById('rotatingCircle');
            const infoTitle = document.getElementById('infoTitle');
            const infoDescription = document.getElementById('infoDescription');

            function updateInfo(index) {
                activeIndex = index;
                infoTitle.textContent = pData[index].title;
                infoDescription.textContent = pData[index].description;
                rotatingCircle.style.transform = `rotate(${index * 120}deg)`;

                pData.forEach((p, i) => {
                    const circle = document.getElementById(p.id);
                    const angle = (i - index) * 120;
                    const x = Math.cos(angle * Math.PI / 180) * 96;
                    const y = Math.sin(angle * Math.PI / 180) * 96;
                    circle.style.transform = `translate(${x}px, ${y}px) scale(${i === index ? 1.1 : 1})`;
                });
            }

            pData.forEach((p, index) => {
                const circle = document.getElementById(p.id);
                circle.addEventListener('click', () => updateInfo(index));
            });

            function autoRotate() {
                updateInfo((activeIndex + 1) % 3);
            }

            setInterval(autoRotate, 5000);

            // Initial setup
            updateInfo(0);
        </script>