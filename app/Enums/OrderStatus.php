<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Pending => app()->getLocale() === 'ar' ? 'قيد الانتظار' : 'Pending',
            self::Processing => app()->getLocale() === 'ar' ? 'قيد المعالجة' : 'Processing',
            self::Shipped => app()->getLocale() === 'ar' ? 'تم الشحن' : 'Shipped',
            self::Delivered => app()->getLocale() === 'ar' ? 'تم التوصيل' : 'Delivered',
            self::Cancelled => app()->getLocale() === 'ar' ? 'ملغي' : 'Cancelled',
            self::Refunded => app()->getLocale() === 'ar' ? 'مسترجع' : 'Refunded',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Processing => 'info',
            self::Shipped => 'primary',
            self::Delivered => 'success',
            self::Cancelled => 'danger',
            self::Refunded => 'gray',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function canTransitionTo(self $newStatus): bool
    {
        return match ($this) {
            self::Pending => in_array($newStatus, [self::Processing, self::Cancelled]),
            self::Processing => in_array($newStatus, [self::Shipped, self::Cancelled]),
            self::Shipped => in_array($newStatus, [self::Delivered]),
            self::Delivered => in_array($newStatus, [self::Refunded]),
            self::Cancelled, self::Refunded => false,
        };
    }
}
