<div class="btn-group" role="group">
    <form action="{{ route('admin.positions.destroy', $id) }}" method="post" class="form-inline">
        @method('DELETE')
        @csrf
        <a href="{{ route("admin.positions.edit", $id) }}" class="btn btn-sm btn-warning">
            <i class="fa fa-edit"></i>
            Edit
        </a> &nbsp;
        <button type="submit" onclick="return confirm('Anda Yakin?')" class="btn btn-sm btn-danger">
            <i class="fa fa-trash"></i>
            Hapus
        </button>
    </form>
</div>
