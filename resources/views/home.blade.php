    @extends('layouts.default')

    @section('header')
    <h2>This is the header! </h2>

   
    @endsection

    @section('maincontent')
    <h1>Home</h1>

    <form action = "{{ route('formsubmitted') }}" method = "post">
    @csrf
    <label for= "fulllname">Full name: </label>
    <input type = "text" id="fulllname" name= "fullname" placeholder = "Type your full name" required>
    <br><br>

    <label for = "email">Email:</label>
    <input type = "text" id="email" name="email" placeholder="Type your e-mail!" required>
    <br><br>
    <button type = "submit">Submit</button>
    
    </form>
    @endsection

    @section('footer')
    <h2>This is the footer!</h2>
    @endsection
    
    
   