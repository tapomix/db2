# Sluggable

Automatically generate a `slug` for an entity.

## Usage

```php
// src/Entity/Sample.php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Tapomix\Doctrine\Behaviors\Contracts\SluggableInterface;
use Tapomix\Doctrine\Behaviors\Trait\Sluggable\SluggableTrait;

#[ORM\Entity]
#[UniqueEntity('slug')]
class Sample implements SluggableInterface
{
    use SluggableTrait;

    // ...

    public function getSlugBase(): string
    {
        // string representing the raw slug for this entity
        return '...';
    }    
}
```

As an alternative, you can also *use* separated traits containing only properties or methods.

`use SluggablePropertiesTrait;`  
`use SluggableMethodsTrait;`
