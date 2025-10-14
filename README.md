# Flash Sale API

A high-performance Laravel API designed to handle limited-stock product sales during flash sales with robust concurrency control, preventing overselling while supporting short-lived holds, checkout processes, and idempotent payment webhooks.

## 🚀 Features

- **Concurrency-Safe Stock Management**: Prevents overselling through database locking and cache-based synchronization
- **Short-Lived Product Holds**: 2-minute reservation system with automatic expiration
- **Idempotent Payment Webhooks**: Handles duplicate webhook calls safely
- **Queue-Based Hold Release**: Automated cleanup of expired holds
- **Comprehensive Testing**: Full flow testing with concurrency scenarios

## 🏗️ Architecture

### Core Components

- **Products**: Limited-stock items available for flash sale
- **Holds**: Temporary reservations that lock stock for 2 minutes
- **Orders**: Purchase requests linked to holds
- **Payment Webhooks**: Idempotent payment processing notifications

### Key Technologies

- **Laravel 12**: Modern PHP framework
- **Database Transactions**: ACID compliance for data integrity
- **Redis/Predis**: Caching and distributed locking
- **Queue System**: Background job processing
- **Laravel Sanctum**: API authentication

## 📋 API Endpoints

### Products
```http
GET /api/products
GET /api/products/{id}
```

### Holds
```http
POST /api/holds
Content-Type: application/json

{
    "product_id": 1,
    "qty": 2
}
```

### Orders
```http
POST /api/orders
Content-Type: application/json

{
    "hold_id": 1
}
```

### Payment Webhooks
```http
POST /api/payments/webhook
Content-Type: application/json

{
    "order_id": 1,
    "status": "success|failed",
    "idempotency_key": "unique-key-123"
}
```

## 🔄 Flash Sale Flow

1. **Product Discovery**: Customer browses available products
2. **Hold Creation**: Customer reserves stock for 2 minutes
3. **Order Placement**: Customer creates order using active hold
4. **Payment Processing**: External payment system processes payment
5. **Webhook Notification**: Payment result updates order status
6. **Stock Deduction**: Successful payments reduce available stock

## 🛡️ Concurrency & Race Condition Prevention

### Multi-Layer Protection

1. **Database Row Locking**: `lockForUpdate()` prevents concurrent modifications
2. **Cache-Based Locks**: Redis locks for product-specific operations
3. **Available Stock Calculation**: Real-time stock minus active holds
4. **Transaction Isolation**: Database transactions ensure consistency

### Hold Management

```php
// Automatic expiration handling
Hold::creating(function ($hold) {
    $hold->expires_at = now()->addMinutes(2);
});

// Queue-based cleanup
ReleaseExpiredHoldJob::dispatch($hold->id)->delay($hold->expires_at);
```

## 🔒 Idempotent Payment Processing

The webhook system ensures duplicate payments are handled safely:

```php
// Idempotency check
if (PaymentWebhook::where('idempotency_key', $key)->exists()) {
    return response(['message' => 'Already processed']);
}

// Atomic processing
DB::transaction(function () use ($data) {
    // Process payment and update order/stock
});
```

## 📊 Database Schema

### Products
```sql
- id (primary key)
- name (string)
- price (decimal 10,2)
- stock (unsigned integer)
- timestamps
```

### Holds
```sql
- id (primary key)
- product_id (foreign key)
- qty (unsigned integer)
- expires_at (timestamp)
- status (active|used|expired)
- timestamps
```

### Orders
```sql
- id (primary key)
- hold_id (foreign key)
- amount (decimal 10,2)
- status (pending|paid|cancelled)
- timestamps
```

### Payment Webhooks
```sql
- id (primary key)
- idempotency_key (unique string)
- payload (json)
- timestamps
```

## 🧪 Testing

Run the comprehensive test suite:

```bash
# Run all tests
composer test

# Run specific flash sale flow test
php artisan test --filter FlashSaleFlowTest
```

### Test Coverage

- ✅ Complete flash sale flow
- ✅ Concurrency scenarios
- ✅ Hold expiration handling
- ✅ Payment webhook idempotency
- ✅ Stock consistency
- ✅ Error handling

## 🚀 Installation & Setup

### Prerequisites

- PHP 8.2+
- Composer
- Redis (for caching and locks)
- MySQL/PostgreSQL

### Quick Start

```bash
# Clone and setup
git clone <repository-url>
cd flash-sale-api

# Install dependencies
composer install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate
php artisan db:seed

# Start development server
composer dev
```

### Development Scripts

```bash
# Full development environment (server + queue + logs + vite)
composer dev

# Run tests
composer test

# Code formatting
./vendor/bin/pint
```

## 🔧 Configuration

### Environment Variables

```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flash_sale
DB_USERNAME=root
DB_PASSWORD=

# Redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Queue
QUEUE_CONNECTION=redis
```

### Hold Configuration

- **Default Hold Duration**: 2 minutes
- **Lock Timeout**: 3 seconds
- **Cache Lock Duration**: 5 seconds

## 🏃‍♂️ Performance Considerations

### Optimizations

- **Database Indexing**: Optimized queries for holds and products
- **Eager Loading**: Reduced N+1 queries in relationships
- **Queue Processing**: Background hold cleanup
- **Cache Strategy**: Redis for distributed locks

### Scalability

- **Horizontal Scaling**: Stateless API design
- **Database Sharding**: Product-based partitioning possible
- **Load Balancing**: Multiple API instances supported
- **Queue Workers**: Multiple workers for job processing

## 📈 Monitoring & Observability

### Key Metrics

- Hold creation rate
- Hold expiration rate
- Order completion rate
- Stock accuracy
- Webhook processing time

### Logging

- Hold lifecycle events
- Payment webhook processing
- Stock level changes
- Error conditions

## 🔐 Security

### API Security

- **Request Validation**: Comprehensive input validation
- **SQL Injection Prevention**: Eloquent ORM protection
- **CSRF Protection**: Laravel built-in CSRF tokens
- **Rate Limiting**: Configurable request limits

### Data Protection

- **Encrypted Storage**: Sensitive data encryption
- **Access Control**: Role-based permissions
- **Audit Trail**: Complete transaction logging

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Write tests for new functionality
4. Ensure all tests pass
5. Submit a pull request

### Code Standards

- PSR-12 coding standards
- Laravel Pint for formatting
- Comprehensive test coverage
- Clear documentation

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🆘 Support

For support and questions:

- Create an issue in the repository
- Check the test files for usage examples
- Review the API documentation

---

**Built with ❤️ using Laravel 12**
