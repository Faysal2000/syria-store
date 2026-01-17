 @if (session('success'))
     <div class="alret alert-success">
         {{ session('success') }}
     </div>
 @endif

 @if ('update')
     <div class="alret alert-info">

         {{ session('update') }}
     </div>
 @endif
 @if ('delete')
     <div class="alret alert-danger">

         {{ session('delete') }}
     </div>
 @endif
