# dotenv-loader

The dotenv-loader is a simple PHP helper that automatically loads in a `.env` file 
from the root of your project into environment variables. It is designed for use in
projects that do not already make use of a `.env` file.

## Quick Start

Simple run `composer require jord-jd/dotenv-loader` to install. 

You'll then be able to create a `.env` file in your project's root directory 
(in the same location as your `composer.json` file). Any variables in the 
`.env` file can then be accessed in any way you wish, such as using PHP's built-in 
`getenv` function.

For an actual example of how to use `dotenv-loader`, see the [`test` directory](test/).

The loader supports both the legacy phpdotenv 2.x line on old PHP runtimes and the maintained phpdotenv 5.x line on current PHP versions. To load a specific directory explicitly, call `dotEnvLoader('/path/to/project')`.
