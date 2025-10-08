# Timestampable

Add \DateTimeImmutable `createdAt` + `updatedAt` on an entity.

## Usage

```php
// src/Entity/Sample.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Tapomix\Doctrine\Behaviors\Contracts\TimestampableInterface;
use Tapomix\Doctrine\Behaviors\Trait\Timestampable\TimestampableTrait;

#[ORM\Entity]
class Sample implements TimestampableInterface
{
    use TimestampableTrait;

    // ...
}
```

As an alternative, you can also *use* separated traits containing only properties or methods.

`use TimestampablePropertiesTrait;`  
`use TimestampableMethodsTrait;`
