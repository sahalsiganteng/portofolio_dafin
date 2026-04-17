<!DOCTYPE html>
<html>
<head>
    <title>My Portofolio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        section {
            padding: 80px 0;
        }

        h2 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 40px;
            color: white;
        }

        /* HERO */
        .hero {
            background: #cfcfcf;
            padding: 100px 0;
            position: relative;
            color: white;
        }

        .hero .circle {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            position: absolute;
            right: 50px;
            top: 50px;

            background-image: url('/images/img.jpeg'); /* GANTI INI */
            background-size: cover;
            background-position: center;
        }

        /* SKILLS */
        #skills {
            background: #2f4f3f;
        }

        /* EXPERIENCE */
        #experience {
            background: #cfcfcf;
            color: white;
            text-align: center;
        }

        /* PROJECT */
        #projects {
            background: #2f4f3f;
        }

        /* ABOUT */
        #about {
            background: #cfcfcf;
            color: white;
            position: relative;
        }

        #about .circle {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            position: absolute;
            right: 50px;
            top: 50px;

            background-image: url('/images/lol.jpeg'); /* ganti ini */
            background-size: cover;
            background-position: center;
        }

        /* CONTACT */
        #contact {
            background: #1e4ed8;
            color: white;
        }

        .card {
            background: #e5e5e5;
            border: none;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">DAFIN</span>
        <div>
            <a class="text-white me-3" href="#skills">Skills</a>
            <a class="text-white me-3" href="#projects">Project</a>
            <a class="text-white me-3" href="#experience">Experience</a>
            <a class="text-white me-3" href="#about">About</a>
            <a class="text-white" href="#contact">Contact</a>
        </div>
    </div>
</nav>

@yield('content')

</body>
</html>