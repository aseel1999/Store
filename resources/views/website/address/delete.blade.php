<div class="modal fade" id="modalDelete{{ $address->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-modal="true">
  <div class="modal-dialog">
      <div class="modal-content">
          <div class="modal-body ms-dele">
              <strong>@lang('website.Delete Address')</strong>
              <p>@lang('website.Are You Sure Want To Remove Address?')</p>
              <button type="button" class="closeModal" data-bs-dismiss="modal" aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
              <ul class="md-log">
                  <li><a class="btn-not" href="{{ route('addresses') }}"><span>@lang('website.No')</span></a></li>
                  <li><a class="btn-site" onclick="delete_address('{{$address->id}}','{{$address->id}}',event)"><span>@lang('website.YES')</span></a></li>
              </ul>
          </div>
      </div>
  </div>
</div>
<script>
    function delete_address(id, iss_id, e) {
           
            e.preventDefault();
            var csrf_token = '{{csrf_token()}}';
            $.ajax({
                type: 'delete',
                headers: {'X-CSRF-TOKEN': csrf_token},
                url: "delete/address/"+id,
                data: {_method: 'delete'},
                success: function (response) {
                    console.log(response);
                    if (response.trim() === 'success') {
                        $('#address-' + id).hide(500);
                        $('#modalDelete' + id).find(".closeModal").trigger("click");

                    } else {
                        swal('Error', {icon: "error"});
                    }
                },
                error: function (e) {

                }
            });
            return false;
        }
</script>