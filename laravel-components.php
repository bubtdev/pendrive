<!-- Program Popup Modal -->
<div id="programModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl shadow-lg max-w-lg w-full p-6 relative">

        <!-- Close Button -->
        <button id="closeModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-xl font-bold">&times;</button>

        <!-- Image -->
        <img src="{{asset('uploads/popup/img.png')}}" alt="Data Science Program" class="w-full object-cover rounded-lg">
    </div>
</div>



<!-- Marquee -->
@if($department->slug == 'department-of-data-science-engineering')
        <!-- Admission Marquee -->
        <section class="py-16 bg-white relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 relative">

                <!-- Fireworks Container -->
                <div id="admission-fireworks"
                     class="absolute inset-0 pointer-events-none z-0"></div>

                <!-- Clickable Admission Box -->
                <a href="/program/bsc-in-data-science"
                   class="relative z-10 block bg-red-600 text-white rounded-2xl shadow-xl overflow-hidden">

                    <div class="flex items-center">

                        <!-- Label -->
                        <span class="bg-black px-6 py-4 font-semibold text-lg whitespace-nowrap">
                    🎓 Admission Open
                </span>

                        <!-- Marquee Wrapper -->
                        <div class="relative overflow-hidden w-full">
                            <div class="marquee-content py-4 text-lg font-medium whitespace-nowrap">
                                Spring 2026 Admission is Going On &nbsp;|&nbsp;
                                B.Sc. in Data Science and Engineering &nbsp;|&nbsp;
                                Limited Seats Available &nbsp;|&nbsp;
                                👉 Click Here for Details
                            </div>
                        </div>

                    </div>
                </a>
            </div>
        </section>
    @endif

    @if($department->slug == 'department-of-computer-science-engineering')
        <!-- Admission Marquee -->
        <section class="py-16 bg-white relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 relative">

                <!-- Fireworks Container -->
                <div id="admission-fireworks"
                     class="absolute inset-0 pointer-events-none z-0"></div>

                <!-- Clickable Admission Box -->
                <a href="/program/msc-in-cse"
                   class="relative z-10 block bg-red-600 text-white rounded-2xl shadow-xl overflow-hidden">

                    <div class="flex items-center">

                        <!-- Label -->
                        <span class="bg-black px-6 py-4 font-semibold text-lg whitespace-nowrap">
                    🎓 Admission Open
                </span>

                        <!-- Marquee Wrapper -->
                        <div class="relative overflow-hidden w-full">
                            <div class="marquee-content py-4 text-lg font-medium whitespace-nowrap">
                                Spring 2026 Admission is Going On &nbsp;|&nbsp;
                                M.Sc. in CSE Programs &nbsp;|&nbsp;
                                Limited Seats Available &nbsp;|&nbsp;
                                👉 Click Here for Details
                            </div>
                        </div>

                    </div>
                </a>
            </div>
        </section>
    @endif
