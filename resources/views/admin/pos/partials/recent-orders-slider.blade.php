@php
    $orders = $orders ?? collect();
@endphp

<div class="{{ $sliderClass }}">
    @forelse($orders as $order)
        @php
            $orderType = trim((string) ($order->order_type ?? 'Order'));
            $orderStatus = trim((string) ($order->status ?? ''));
            $rawKitchenStatus = trim((string) ($order->kitchen_status ?? $orderStatus ?: 'Pending'));
            $normalizedStatus = strtolower($rawKitchenStatus);

            // Normalize kitchen flow labels (start -> inprogress -> done), and delivered -> Completed
            $displayStatus = $rawKitchenStatus !== '' ? $rawKitchenStatus : 'Pending';
            if (strtolower($orderStatus) === 'delivered') {
                $displayStatus = 'Completed';
                $normalizedStatus = 'completed';
            } elseif (in_array($normalizedStatus, ['done', 'completed', 'complete', 'served'], true)) {
                $displayStatus = 'Done';
                $normalizedStatus = 'done';
            } elseif (in_array($normalizedStatus, ['start', 'started'], true)) {
                $displayStatus = 'Start';
                $normalizedStatus = 'start';
            } elseif (in_array($normalizedStatus, ['inprogress', 'in progress', 'processing', 'preparing'], true)) {
                $displayStatus = 'Inprogress';
                $normalizedStatus = 'inprogress';
            }
            $displayNumber = str_pad((string) ($order->token_no ?: $order->id), 5, '0', STR_PAD_LEFT);
            $customerName = trim((string) ($order->customer_name ?: optional($order->customer)->name ?: 'Walk-in Customer'));
            $createdAt = null;
            if (!empty($order->created_at)) {
                $createdAt = $order->created_at instanceof \Illuminate\Support\Carbon
                    ? $order->created_at->copy()
                    : \Illuminate\Support\Carbon::parse($order->created_at, config('app.timezone'));
            } elseif (!empty($order->order_date)) {
                $createdAt = \Illuminate\Support\Carbon::parse($order->order_date, config('app.timezone'));
            }
            if ($createdAt) {
                $createdAt = $createdAt->timezone(config('app.timezone'));
            }

            $timeLabel = $createdAt ? $createdAt->format('h:i A') : '--:--';
            $timeMeta = $orderType === 'Table' ? trim((string) ($order->table_name ?: 'Table')) : null;
            $elapsedMinutes = null;
            if ($createdAt) {
                $elapsedSeconds = abs(now()->setTimezone($createdAt->getTimezone())->diffInSeconds($createdAt, false));
                $elapsedMinutes = (int) ceil($elapsedSeconds / 60);
            }

            if ($elapsedMinutes === null) {
                $ageLabel = 'N/A';
                $ageClass = 'secondary';
            } else {
                $ageLabel = $elapsedMinutes . ' Min' . ($elapsedMinutes === 1 ? '' : 's');
                $ageClass = $elapsedMinutes <= 15 ? 'success' : ($elapsedMinutes <= 30 ? 'warning' : 'danger');
            }

            $progressWidth = 25;
            $progressClass = 'primary';
            $statusIcon = 'icon-clock';

            if (str_contains($normalizedStatus, 'cancel') || str_contains($normalizedStatus, 'unpaid')) {
                $progressWidth = 100;
                $progressClass = 'danger';
                $statusIcon = 'icon-x';
            } elseif (in_array($normalizedStatus, ['done', 'completed', 'complete', 'served', 'delivered'], true)) {
                $progressWidth = 100;
                $progressClass = 'success';
                $statusIcon = 'icon-check-check';
            } elseif (in_array($normalizedStatus, ['inprogress', 'in progress', 'processing', 'preparing', 'out for delivery'], true)) {
                $progressWidth = 65;
                $progressClass = 'warning';
                $statusIcon = 'icon-loader';
            } elseif ($normalizedStatus === 'start') {
                $progressWidth = 35;
                $progressClass = 'info';
                $statusIcon = 'icon-play';
            }

            $typeIcon = 'icon-hand-platter';
            switch (strtolower($orderType)) {
                case 'delivery':
                    $typeIcon = 'icon-check-check';
                    break;
                case 'take away':
                case 'takeaway':
                    $typeIcon = 'icon-shopping-bag';
                    break;
                case 'table':
                    $typeIcon = 'icon-concierge-bell';
                    break;
            }
        @endphp

        <div class="slide-item">
            <div class="order-item">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <div>
                        <p class="fs-12 mb-1">#{{ $displayNumber }}</p>
                        <h6 class="fs-14 fw-semibold mb-1">{{ $customerName }}</h6>
                        <p class="fs-13 mb-0 {{ $timeMeta ? 'd-flex align-items-center gap-2' : '' }}">
                            {{ $timeLabel }}
                            @if($timeMeta)
                                <span class="even-line"></span>{{ $timeMeta }}
                            @endif
                        </p>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-light text-dark d-flex align-items-center mb-3">
                            <i class="{{ $typeIcon }} text-dark me-1"></i>{{ $orderType }}
                        </span>
                        <div class="time badge bg-{{ $ageClass }} rounded-pill fs-12 fw-normal">
                            <span class="me-1"><i class="icon-clock-arrow-up"></i></span>
                            {{ $ageLabel }}
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div class="progress-item">
                        <div class="progress-bar bg-{{ $progressClass }}" style="width: {{ $progressWidth }}%;"></div>
                    </div>
                    <p class="mb-0 fs-10 fw-normal d-flex align-items-center">
                        <i class="{{ $statusIcon }} me-1"></i>{{ $displayStatus }}
                    </p>
                </div>
            </div>
        </div>
    @empty
        <div class="slide-item">
            <div class="order-item h-100 d-flex align-items-center justify-content-center text-center">
                <div>
                    <h6 class="fs-14 fw-semibold mb-1">No recent orders</h6>
                    <p class="fs-13 mb-0">New POS orders will appear here.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>
