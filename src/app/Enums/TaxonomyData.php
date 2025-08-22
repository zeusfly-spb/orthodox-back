<?php

declare(strict_types=1);

namespace App\Enums;

enum TaxonomyData: string
{
    case ENTITY_TYPE_PARENT = '{
        "title": "Типы инфраструктуры",
        "slug": "entities",
        "type": "entityType"
    }';

    case ENTITY_TYPE_CHILDREN = '[
        {"title": "Митрополия", "slug": "metropolitanate"},
        {"title": "Епархия", "slug": "diocese"},
        {"title": "Монастырь", "slug": "monastery"},
        {"title": "Храм", "slug": "church"},
        {"title": "Святыня", "slug": "shrine"},
        {"title": "Объект размещения", "slug": "accommodation"},
        {"title": "Пункт питания", "slug": "meal"},
        {"title": "Транспортная компания", "slug": "transport"},
        {"title": "Страховая компания", "slug": "insurance"},
        {"title": "Гид", "slug": "guide"}
    ]';

    case TOUR_CATEGORY_PARENT = '{
        "title": "Категории туров",
        "slug": "tour-categories",
        "type": "tourCategory"
    }';

    case TOUR_CATEGORY_CHILDREN = '[
        "Паломнический тур",
        "Туристический тур",
        "Экскурсия",
        "Мастер-класс",
        "Лекторий",
        "Деловая поездка",
        "Иные услуги"
    ]';

    case TOUR_TYPE_PARENT = '{
        "title": "Типы туров",
        "slug": "tour-types",
        "type": "tourType"
    }';

    case TOUR_TYPE_CHILDREN = '[
        "Групповой",
        "Одна персона",
        "Сборный",
        "Периодический",
        "Регулярный",
        "Под запрос",
        "Россия",
        "За рубеж",
        "Однодневный",
        "Многодневный",
        "Есть ограничения",
        "Детский"
    ]';

    case TOUR_TRANSPORT_PARENT = '{
        "title": "Транспорт туров",
        "slug": "tour-transports",
        "type": "tourTransport"
    }';

    case TOUR_TRANSPORT_CHILDREN = '[
        "Пеший",
        "Автобус",
        "Электропоезд",
        "Поезд дальнего следования",
        "Авиа",
        "Комбинированный",
        "Водный транспорт"
    ]';

    case TOUR_STATUS_PARENT = '{
        "title": "Статусы туров",
        "slug": "tour-statuses",
        "type": "tourStatus"
    }';

    case TOUR_STATUS_CHILDREN = '[
        "Опубликовано",
        "Не опубликовано",
        "Базовый",
        "По заявке"
    ]';

    case BOOKING_STATUS_PARENT = '{
        "title": "Статусы заявок",
        "slug": "booking-statuses",
        "type": "bookingStatus"
    }';

    case BOOKING_STATUS_CHILDREN = '[
        {"title": "Новая", "slug": "pending"},
        {"title": "В работе", "slug": "confirmed"},
        {"title": "Аннулировано", "slug": "cancelled"},
        {"title": "Завершено", "slug": "completed"},
    ]';

    case PAYMENT_STATUS_PARENT = '{
        "title": "Статусы оплаты",
        "slug": "payment-statuses",
        "type": "paymentStatus"
    }';

    case PAYMENT_STATUS_CHILDREN = '[
        {"title": "Не оплачено", "slug": "pending"},
        {"title": "Оплачено", "slug": "paid"},
        {"title": "Частично оплачено", "slug": "paid-partially"},
        {"title": "Аннулировано", "slug": "cancelled"},
        {"title": "Возврат", "slug": "refunded"}
    ]';

    /**
     * Get all taxonomy data as an associative array
     */
    public static function getAllData(): array
    {
        return [
            'entityTypes' => [
                'parent' => self::ENTITY_TYPE_PARENT->getData(),
                'children' => self::ENTITY_TYPE_CHILDREN->getData(),
            ],
            'tourCategories' => [
                'parent' => self::TOUR_CATEGORY_PARENT->getData(),
                'children' => self::TOUR_CATEGORY_CHILDREN->getData(),
            ],
            'tourTypes' => [
                'parent' => self::TOUR_TYPE_PARENT->getData(),
                'children' => self::TOUR_TYPE_CHILDREN->getData(),
            ],
            'tourTransports' => [
                'parent' => self::TOUR_TRANSPORT_PARENT->getData(),
                'children' => self::TOUR_TRANSPORT_CHILDREN->getData(),
            ],
            'tourStatuses' => [
                'parent' => self::TOUR_STATUS_PARENT->getData(),
                'children' => self::TOUR_STATUS_CHILDREN->getData(),
            ],
        ];
    }

    /**
     * Get decoded JSON data as array
     */
    public function getData(): array
    {
        return json_decode($this->value, true);
    }
}
