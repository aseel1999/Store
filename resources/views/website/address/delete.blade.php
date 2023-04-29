<div class="modal fade" id="modalDelete{{ $address->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-modal="true">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-body ms-dele">
              <strong>Delete Address</strong>
              <p>Are You Sure Want To Remove Address?</p>
              <button type="button" class="closeModal" data-bs-dismiss="modal" aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
              <ul class="md-log">
                  <li><a class="btn-not"href="{{ route('addresses') }}"><span>NO</span></a></li>
                  <li><a class="btn-site"id="{{ $address->id }}" onclick="destroy(this.id)"><span>YES</span></a></li>
              </ul>
          </div>
      </div>
  </div>
</div>
<script>
    function destroy(id){
        
    $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                   },
                type: 'DELETE',
                url: "/delete/address/"+id,
                dataType: 'json',
                success:function(data){
                    
                    const Toast = Swal.mixin({
                  toast: true,
                  position: 'top-end',
                  
                  showConfirmButton: false,
                  timer: 3000 
            })
            if ($.isEmptyObject(data.error)) {
                    
                    Toast.fire({
                    type: 'success',
                    icon: 'success', 
                    title: data.success, 
                    })

            }else{
               
           Toast.fire({
                    type: 'error',
                    icon: 'error', 
                    title: data.error, 
                    })
                }

              // End Message  


                }
            })
        }
</script>