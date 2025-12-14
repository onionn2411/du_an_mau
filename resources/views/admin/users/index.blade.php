@extends('admin.layout')
@section('title', 'Quản lý tài khoản')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h2 class="fw-bold text-dark mb-1">Quản lý tài khoản</h2>
        <p class="text-muted">Tổng cộng: <strong>{{ $users->total() }}</strong> người dùng</p>
    </div>
    <div class="text-muted small">
        <i class="bi bi-clock"></i> Cập nhật: {{ now()->format('d/m/Y H:i') }}
    </div>
</div>

<div class="card border-0 shadow-lg rounded-3 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width: 900px;">
                <thead class="bg-gradient text-white" style="background: linear-gradient(135deg, #1e3c72, #2a5298);">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Người dùng</th>
                        <th>Liên hệ</th>
                        <th>Quyền</th>
                        <th>Trạng thái</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr class="border-start border-3 {{ $user->status === 'banned' ? 'border-danger opacity-75' : 'border-success' }}">
                        <td class="ps-4 fw-bold">#{{ $user->id }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar bg-light rounded-circle text-center me-3 d-flex align-items-center justify-content-center" style="width:44px;height:44px;">
                                    <i class="bi bi-person-fill fs-4 text-primary"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">{{ $user->name }}</div>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </div>
                            </div>
                        </td>

                        <!-- PHẦN LIÊN HỆ – ĐÃ FIX 100% KHÔNG LỖI HTML -->
                        <td>
                            <div class="fw-medium">
                                @if($user->phone)
                                    {{ $user->phone }}
                                @else
                                    <span class="text-muted">Chưa có số điện thoại</span>
                                @endif
                            </div>
                            <small class="text-muted d-block">
                                @if($user->address)
                                    {{ $user->address }}
                                @else
                                    Chưa cập nhật địa chỉ
                                @endif
                            </small>
                        </td>
                        <!-- END FIX -->

                        <td>
                            <span class="badge rounded-pill px-3 py-2 fs-6 {{ $user->role === 'admin' ? 'bg-danger' : 'bg-primary' }}">
                                {{ $user->role === 'admin' ? 'Quản trị viên' : 'Khách hàng' }}
                            </span>
                        </td>
                        <td>
                            @if($user->status === 'banned')
                                <span class="badge bg-danger px-3 py-2">Đã khóa</span>
                            @else
                                <span class="badge bg-success px-3 py-2">Hoạt động</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-primary" title="Xem">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-warning" title="Sửa">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.users.toggle', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $user->status === 'active' ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                            title="{{ $user->status === 'active' ? 'Khóa' : 'Mở khóa' }}">
                                        <i class="bi bi-{{ $user->status === 'active' ? 'lock' : 'unlock' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.users.reset-password', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-info" title="Reset mật khẩu về 12345678"
                                            onclick="return confirm('Reset mật khẩu về 12345678 cho tài khoản này?')">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1"></i><br>
                            Chưa có người dùng nào
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-light border-top-0">
        {{ $users->links() }}
    </div>
</div>
@endsection