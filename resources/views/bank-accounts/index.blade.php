<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Danh sách tài khoản</title>
        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 p-6">
        <div class="mx-auto max-w-6xl">
            <div class="mb-8 flex flex-col gap-4 rounded-3xl bg-white px-6 py-6 shadow-lg ring-1 ring-slate-200 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-sky-600">Danh sách tài khoản</p>
                    <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-900">Tất cả tài khoản ngân hàng</h1>
                    <p class="mt-2 text-sm text-slate-600">Hiển thị {{ $bankAccounts->total() }} tài khoản, mỗi trang {{ $bankAccounts->perPage() }} mục.</p>
                </div>
                <a href="{{ route('bank-accounts.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Thêm tài khoản mới</a>
            </div>

            <div class="overflow-hidden rounded-3xl bg-white shadow-lg ring-1 ring-slate-200">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">#</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Họ tên</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Số tài khoản</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Số điện thoại</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Số dư</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Ngày tạo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($bankAccounts as $index => $account)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $bankAccounts->firstItem() + $index }}</td>
                                <td class="px-6 py-4 text-sm text-slate-900">{{ $account->full_name }}</td>
                                <td class="px-6 py-4 text-sm text-slate-900">{{ $account->account_number }}</td>
                                <td class="px-6 py-4 text-sm text-slate-900">{{ $account->email }}</td>
                                <td class="px-6 py-4 text-sm text-slate-900">{{ $account->phone }}</td>
                                <td class="px-6 py-4 text-sm text-right text-slate-900 font-semibold">{{ number_format($account->balance, 0, ',', '.') }}đ</td>
                                <td class="px-6 py-4 text-sm text-slate-500">{{ $account->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-sm text-slate-500">Chưa có tài khoản nào. Vui lòng thêm tài khoản mới.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex items-center justify-between rounded-3xl bg-white px-6 py-4 shadow-lg ring-1 ring-slate-200">
                <p class="text-sm text-slate-600">Hiển thị trang {{ $bankAccounts->currentPage() }} trên {{ $bankAccounts->lastPage() }}.</p>
                <div>
                    {{ $bankAccounts->links() }}
                </div>
            </div>
        </div>
    </body>
</html>
