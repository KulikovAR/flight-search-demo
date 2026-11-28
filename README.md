# flight-search-demo

Пример поиска авиабилетов: слои, контракты, DTO.
Это не запускаемый проект - код поставщиков (SDK), модели и базовые классы Laravel
сюда не входят, namespaces-ы те же, что в основном проекте.

## Слои

```
SDK поставщика -> Интеграция -> Кэш -> Точка входа ─► HTTP
 (не входит)     (адаптер +     (декоратор)  (fallback,      (FormRequest,
                  маппер)                     фильтр,         Resource)
                                              пагинация)
```

| Слой | Где | Что знает |
|---|---|---|
| Интеграция | `Services/Flights/Suppliers/<Supplier>/` | формат ответа поставщика; переводит его в `FlightSearchDataset` |
| Кэш | `Services/Flights/Cache/` | как хранить датасет; поставщика не знает |
| Точка входа | `Services/Flights/FlightSearchService` | какого поставщика спросить, fallback, фильтры и страница |
| HTTP | `Http/` | формат запроса и ответа для фронта |

Все слои ниже HTTP общаются только DTO из `Services/Flights/Data/` — массивов
поставщика выше интеграционного слоя нет.

## Ключевое

- Один контракт `Contracts/FlightSupplier` — его реализуют адаптеры поставщиков
  и `CachingFlightSupplier`, поэтому кэш как декоратор.
- **Поставщик выбирается по имени** через `FlightSupplierManager` (паттерн Laravel
  `Manager`);
-  `FlightSearchQuery` определяет поиск и ключ
  кэша; `ResultView` (фильтры, страница) накладывается на один закэшированный датасет.
- **Время — Unix timestamp**, `CarbonImmutable` создаётся по требованию: в кэше
  тысячи сегментов, Carbon тратит больше памяти.
- **Побочные эффекты — событием.** Адаптер TravelPayouts бросает `FlightsFetched`,
  справочники обновляет `Listeners/SyncFlightDirectories` только на свежих ответах.
- **Ошибка поиска** — `FlightSearchFailedException` сама рендерит ответ; в контроллере
  нет `try/catch`.

## Путь одного запроса

1. `FlightSearchController` -> `FlightSearchRequest` валидирует и собирает
   `FlightSearchQuery`, `ResultView`, режим кэша, имя поставщика.
2. `FlightSearchService` берёт поставщика у `FlightSupplierManager`
   и оборачивает в кэш (`SupplierCache::decorate`).
3. `CachingFlightSupplier`: попадание - датасэт из кэша; промах - спрашивает
   адаптер, обрезает до N дешёвых, кэширует только завершённый поиск.
4. Ошибка -> повтор через TravelPayouts; не вышло — `FlightSearchFailedException`.
5. `TicketFilterService` + пагинация → `FlightSearchResult` →
   `FlightSearchResultResource` (прежний JSON для фронта).
