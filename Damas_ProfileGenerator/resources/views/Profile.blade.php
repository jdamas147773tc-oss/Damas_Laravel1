<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Profile Generator</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
rel="stylesheet" integrity="sha384-
EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
crossorigin="anonymous">
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
integrity="sha384-
MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
crossorigin="anonymous"></script>
</head>
<head>
    <style>
        body {
           background-image: url('https://www.bing.com/th/id/OGC.5b082b57f17e55f3e6a3c22cea8d8582?pid=1.7&rurl=https%3a%2f%2fgiffiles.alphacoders.com%2f211%2f211931.gif&ehk=skq0k7ObWUQiSrQF1KHA4CKHrBvDtWkimzK4Q9vNCEg%3d');
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h2 {
            font-weight: 700;
            color: #06090f;
            text-shadow: 1px 1px 2px rgba(68, 67, 67, 0.1);
        }

        form.card {
            border-radius: 12px;
            background-color: #1fb2d7;
            border: 1px solid #dee2e6;
            width: 600px;
            margin: auto;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
        }

        input[type="text"], 
        input[type="number"], 
        input[type="email"], 
        textarea {
            border-radius: 8px;
            border: 1px solid #ced4da;
            transition: all 0.3s ease;
        }

        input:focus, textarea:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 5px rgba(13,110,253,0.5);
        }

        .btn {
            min-width: 120px;   
            text-align: center; 
        }

        .btn-primary, .btn-danger {
            display: inline-block;   
            margin-top: 10px;
        }


        .card.p-3 {
            border-radius: 10px;
            background-color: #1fb2d7;
            border: 1px solid #dee2e6;

        }

        .card.p-3 p {
            margin: 5px 0;
            font-size: 15px;
          
            
        }

        .mt-5 h4 {
            color: #c6ff7c;
            font-weight: 700;
           
        }
        .profile-container {
             width: 600px;
            margin: 20px auto;
        }


    </style>
</head>

</style>
<body class="bg-light">

<div class="container mt-5">
    

    <form method="POST" action="{{ route('profile.store') }}" class="card p-4 shadow-sm">
        <h2 class="mb-4 text-center">Personal Profile Generator</h2>

        @csrf
        <div class="mb-3">
            <label class="form-label">First Name</label>
            <input type="text" name="fname" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Last Name</label>
            <input type="text" name="lname" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Course</label>
            <input type="text" name="course" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label><br>
            <input type="radio" name="gender" value="Male"> Male
            <input type="radio" name="gender" value="Female" class="ms-3"> Female
        </div>

        <div class="mb-3">
            <label class="form-label">Hobbies</label><br>
            <input type="checkbox" name="hobbies[]" value="Movies"> Movies
            <input type="checkbox" name="hobbies[]" value="Gaming" class="ms-3"> Gaming
            <input type="checkbox" name="hobbies[]" value="Travel" class="ms-3"> Travel
            <input type="checkbox" name="hobbies[]" value="Sports" class="ms-3"> Sports
            <input type="checkbox" name="hobbies[]" value="Cooking" class="ms-3"> Cooking
        </div>

        <div class="mb-3">
            <label class="form-label">Short Biography</label>
            <textarea name="biography" class="form-control" rows="3"></textarea>    
        </div>

            <div class="d-flex mt-3">
        <button type="submit" class="btn btn-primary me-2">Submit</button>
            </div>

    </form>


   @if(session('profiles'))
    <div class="mt-5">
        <div class="profile-container">
        <h4>Generated Profiles</h4>
        <form method="POST" action="{{ route('profile.deleteAll') }}">
                      @csrf
                      <button type="submit" class="btn btn-danger mb-3">
                          Delete All Profiles
                      </button>
                </form>
        @foreach(session('profiles') as $index => $profile)
            <div class="card p-3 mb-3 shadow-sm">
                <p><strong>Name:</strong> 
                    {{ $profile['fname'] ?? '' }} {{ $profile['lname'] ?? '' }}
                </p>
                <p><strong>Age:</strong> {{ $profile['age'] ?? '' }}</p>
                <p><strong>Program:</strong> {{ $profile['course'] ?? '' }}</p>
                <p><strong>Email:</strong> {{ $profile['email'] ?? '' }}</p>
                <p><strong>Gender:</strong> {{ $profile['gender'] ?? '' }}</p>
                <p><strong>Hobbies:</strong> 
                    {{ !empty($profile['hobbies']) ? implode(', ', $profile['hobbies']) : '' }}
                </p>
                <p><strong>Biography:</strong> {{ $profile['biography'] ?? '' }}</p>

               
            </div>
        @endforeach
    </div>
@endif



</body>
</html>
