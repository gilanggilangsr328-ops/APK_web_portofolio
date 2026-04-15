<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name ?? 'Portfolio' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head> 
<body class="bg-gray-100 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-white shadow p-4 fixed w-full top-0 z-50">
        <div class="container mx-auto flex justify-between">
            <h1 class="font-bold text-xl">
                {{ $user->name ?? 'My Portofolio' }}
            </h1>
            <div class="space-x-4">
                <a href="#about">About</a>
                <a href="#skills">Skills</a>
                <a href="#projects">Projects</a>
                <a href="#experience">Experience</a>
                <a href="#contact">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="h-screen flex items-center justify-center bg-gradient-to-r from-blue-500 to-indigo-600 text-white">
        <div class="text-center">
            <h1 class="text-4xl font-bold mb-2">
                <div class="w-28 h-28 mx-auto mb-6 rounded-full overflow-hidden 
            bg-gradient-to-r from-blue-500 to-indigo-500 
            flex items-center justify-center shadow-xl">

    <img src="{{ asset('image/image.png') }}"
         class="w-full h-full object-cover rounded-full">
</div>
                {{ $user->name ?? 'Im Gilang s.r' }}
            </h1>
            <p class="text-lg">
                {{ $user->email ?? 'gilanggilangsr328@gmail.com' }}
            </p>
        </div>
    </section>

    <!-- About -->
    <section id="about" class="py-16 container mx-auto px-4">
        <h2 class="text-2xl font-bold mb-4">About Me</h2>
        <p>Saya murid SMKN4 TASIKMALAYA, saya kelas 11 PPLG3 selama 2 tahun saya bersekolah di SMKN 4 memiliki kemampuan berkomunikasi dengan baik, berkembang di keahlian game</p>
    </section>

    <!-- Skills -->
    <section id="skills" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6">Skills</h2>

            @if(!empty($skills) && count($skills))
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($skills as $skill)
                        <div class="bg-gray-100 p-4 rounded shadow text-center">
                            {{ $skill->name }}
                        </div>
                    @endforeach
                </div>
            @else
                <p>Peternak muda</p>
            @endif

        </div>
    </section>

    <!-- Projects -->
    <section id="projects" class="py-16 container mx-auto px-4">
        <h2 class="text-2xl font-bold mb-6">Projects</h2>

        @if(!empty($projects) && count($projects))
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($projects as $project)
                    <div class="bg-white p-4 rounded shadow">
                        <h3 class="font-bold text-lg">{{ $project->title }}</h3>
                        <p class="text-sm mt-2">{{ $project->description }}</p>
                        @if(!empty($project->link))
                            <a href="{{ $project->link }}" class="text-blue-500 mt-2 inline-block" target="_blank">View</a>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p>Miliarderr</p>
        @endif

    </section>

    <!-- Experience -->
    <section id="experience" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6">Experience</h2>

            @if(!empty($experiences) && count($experiences))
                <div class="space-y-4">
                    @foreach($experiences as $exp)
                        <div class="bg-gray-100 p-4 rounded shadow">
                            <h3 class="font-semibold">{{ $exp->position }}</h3>
                            <p class="text-sm">{{ $exp->company }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $exp->start_date }} - {{ $exp->end_date ?? 'Present' }}
                            </p>
                            <p class="mt-2 text-sm">{{ $exp->description }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p>PT es teh jaya abadi</p>
            @endif

        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="py-16 container mx-auto px-4">
        <h2 class="text-2xl font-bold mb-4">Contact</h2>
        <div class="bg-white p-6 rounded shadow">
            <p>Email: gilanggilangsr328@gmail.com</p>
            <p>Phone: {{ +6287859042217 }}</p>
            <p>Address: jln Leuwianyar</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center p-4 mt-10">
        <p>@ {{ date('Y') }} {{ $user->name ?? 'Gilang s.r' }}. All rights reserved.</p>
    </footer>

</body>
</html>