<!doctype html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>جدول بسيط - Bootstrap</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light p-4">
    <div class="container">
      <h2 class="mb-4 text-center">              جدول المستخدمين            </h2>
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>user</th>
              <th>phone</th>
              <th>address</th>
               <th>email</th>
            </tr>
          </thead>
          <tbody>
            @foreach($profiles as $p)
            <tr>
              <td>{{ $p->id}}</td>
              <td>{{$p->user->name}}</td>
              <td>{{$p->phone}}</td>
              <td>{{$p->address}}</td>
              <td>{{$p->user->email}}</td>
             <td><a href="{{route('project3.profiles.edit',$p->id)}}">edit</a> </td>
              
            </tr>
           @endforeach
            
          </tbody>
        </table>
      </div>
    </div>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>


