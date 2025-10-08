# Tapomix / Doctrine-Behaviors

## Installation

The library is not (yet) published on packagist so you need to add manually the url of the repository in **composer.json**.

```yaml
// composer.json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "git@github.com:tapomix/doctrine-behaviors.git"
        }
    ]    
}
```

And then you wan simply require the package with :

```bash
composer require tapomix/doctrine-behaviors
```

## Configuration

You can create a config file named **config/packages/tapomix_doctrine_behaviors.yaml**.

```yaml
// config/packages/tapomix_doctrine_behaviors.yaml
tapomix_doctrine_behaviors:
    sluggable:
        separator: '-' # default value
```

## Usage

See specific documentation for each available behaviors :

- [Sluggable](docs/sluggable.md)

- [Timestampable](docs/timestampable.md)

- [Updatable](docs/updatable.md)

- [Uuidable](docs/uuidable.md)
