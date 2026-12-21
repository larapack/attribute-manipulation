<?php

namespace Larapack\AttributeManipulation\Tests;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Larapack\AttributeManipulation\Manipulateable;

class ManipulateableTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('notes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title')->nullable();
            $table->string('body')->nullable();
        });
    }

    public function testSetterManipulatorsChangeTheStoredValue()
    {
        $note = new UppercaseNote(['title' => 'hello']);

        $this->assertSame('HELLO', $note->getOriginalAttribute('title'));
    }

    public function testGetterManipulatorsChangeTheReturnedValue()
    {
        $note = new UppercaseNote();
        $note->setOriginalAttribute('body', 'stored');

        $this->assertSame('stored!', $note->body);
        $this->assertSame('stored', $note->getOriginalAttribute('body'));
    }

    public function testManipulatorsRunInTheOrderTheyWereAdded()
    {
        $note = new UppercaseNote(['body' => 'abc']);

        // Setter: uppercase, then wrap. Getter: add "!".
        $this->assertSame('[ABC]', $note->getOriginalAttribute('body'));
        $this->assertSame('[ABC]!', $note->body);
    }

    public function testValuesSurviveARoundTripThroughTheDatabase()
    {
        UppercaseNote::create(['title' => 'saved']);

        $this->assertSame('SAVED!', UppercaseNote::first()->title);
    }

    public function testAChildModelDoesNotRunManipulatorsTwice()
    {
        $note = new ChildNote(['title' => 'once']);

        $this->assertSame('ONCE', $note->getOriginalAttribute('title'));
        $this->assertSame('ONCE!', $note->title);
    }

    public function testBootingAModelAgainDoesNotAddManipulatorsTwice()
    {
        new UppercaseNote();
        UppercaseNote::clearBootedModels();

        $note = new UppercaseNote(['title' => 'again']);

        $this->assertSame('AGAIN', $note->getOriginalAttribute('title'));
        $this->assertSame('AGAIN!', $note->title);
    }

    public function testModelsWithoutManipulatorsAreUntouched()
    {
        $note = new PlainNote(['title' => 'plain']);

        $this->assertSame('plain', $note->title);
    }
}

class UppercaseNote extends Model
{
    use Manipulateable;

    protected $table = 'notes';
    protected $guarded = [];
    public $timestamps = false;

    protected static function boot()
    {
        parent::boot();

        static::addSetterManipulator(function ($model, $key, $value) {
            return is_string($value) ? strtoupper($value) : $value;
        });

        static::addSetterManipulator(function ($model, $key, $value) {
            return $key === 'body' ? "[{$value}]" : $value;
        });

        static::addGetterManipulator(function ($model, $key, $value) {
            return in_array($key, ['title', 'body'], true) && is_string($value) ? $value.'!' : $value;
        });
    }
}

class ChildNote extends UppercaseNote
{
}

class PlainNote extends Model
{
    use Manipulateable;

    protected $table = 'notes';
    protected $guarded = [];
    public $timestamps = false;
}
