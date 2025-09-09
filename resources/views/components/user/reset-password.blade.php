<div>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-dark   " data-toggle="modal" data-target="#ResetPassword{{ $id }}">
        <i class="fas fa-lock-open"></i>
    </button>

    <!-- Modal -->
    <div class="modal fade" id="ResetPassword{{ $id }}" tabindex="-1" aria-labelledby="ResetPasswordLabel"
        aria-hidden="true">
        <form action="{{ route('resetPassword') }}" method="post">
            @csrf
            <input type="hidden" name="id" value="{{ $id }}">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="ResetPasswordLabel">Reset Password</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <small>Password yang direset akan kembali dafault (12345678)</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger">Reset Password</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

</div>
