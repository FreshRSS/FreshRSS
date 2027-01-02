<?php
declare(strict_types=1);

use Rector\CodeQuality\Rector\FunctionLike\SimplifyUselessVariableRector;
use Rector\CodingStyle\Rector\FuncCall\FunctionFirstClassCallableRector;
use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\ClassMethod\RemoveUselessParamTagRector;
use Rector\DeadCode\Rector\ClassMethod\RemoveUselessReturnTagRector;
use Rector\DeadCode\Rector\Property\RemoveUselessVarTagRector;
use Rector\DeadCode\Rector\Ternary\TernaryToBooleanOrFalseToBooleanAndRector;
use Rector\DeadCode\Rector\TryCatch\RemoveDeadTryCatchRector;
use Rector\Php70\Rector\Ternary\TernaryToNullCoalescingRector;
use Rector\Php74\Rector\Assign\NullCoalescingOperatorRector;
use Rector\Php74\Rector\If_\IfToNullCoalescingAssignRector;
use Rector\Php80\Rector\FuncCall\ClassOnObjectRector;
use Rector\PHPUnit\CodeQuality\Rector\MethodCall\AssertEmptyNullableObjectToAssertInstanceofRector;
use Rector\PHPUnit\CodeQuality\Rector\MethodCall\AssertEqualsToSameRector;
use Rector\PHPUnit\CodeQuality\Rector\MethodCall\AssertTrueFalseToSpecificMethodRector;
use Rector\PHPUnit\PHPUnit60\Rector\MethodCall\GetMockBuilderGetMockToCreateMockRector;
use Rector\TypeDeclaration\Rector\ArrowFunction\AddArrowFunctionReturnTypeRector;
use Rector\TypeDeclaration\Rector\ClassLike\AddVoidReturnTypeWhereNoReturnRector;
use Rector\TypeDeclaration\Rector\ClassLike\OwnClassNameToSelfRector;
use Rector\TypeDeclaration\Rector\ClassLike\OwnClassTypeToSelfRector;
use Rector\TypeDeclaration\Rector\ClassMethod\ReturnNeverTypeRector;
use Rector\TypeDeclaration\Rector\Closure\ClosureReturnTypeRector;
use Rector\TypeDeclarationDocblocks\Rector\Property\MergePhpstanDocTagIntoNativeRector;

return RectorConfig::configure()
	->withPaths([__DIR__])
	->withSkip([
		// Libraries managed by Composer
		__DIR__ . '/lib/marienfressinaud',
		__DIR__ . '/lib/phpgt',
		__DIR__ . '/lib/phpmailer',
		__DIR__ . '/lib/simplepie',
		__DIR__ . '/extensions/node_modules',
		__DIR__ . '/extensions/vendor',
		__DIR__ . '/node_modules',
		__DIR__ . '/vendor',
		// Left as they are on purpose
		IfToNullCoalescingAssignRector::class => [
			__DIR__ . '/app/Models/EntryDAO.php',
			__DIR__ . '/app/Models/Feed.php',
		],
		// Keep the comment on its line
		SimplifyUselessVariableRector::class => [
			__DIR__ . '/app/Utils/dotNotationUtil.php',
		],
	])
	->withRules([
		AddArrowFunctionReturnTypeRector::class,
		AddVoidReturnTypeWhereNoReturnRector::class,
		AssertEmptyNullableObjectToAssertInstanceofRector::class,
		AssertEqualsToSameRector::class,
		AssertTrueFalseToSpecificMethodRector::class,
		ClassOnObjectRector::class,
		ClosureReturnTypeRector::class,
		FunctionFirstClassCallableRector::class,
		GetMockBuilderGetMockToCreateMockRector::class,
		IfToNullCoalescingAssignRector::class,
		MergePhpstanDocTagIntoNativeRector::class,
		NullCoalescingOperatorRector::class,
		OwnClassNameToSelfRector::class,
		OwnClassTypeToSelfRector::class,
		RemoveDeadTryCatchRector::class,
		RemoveUselessParamTagRector::class,
		RemoveUselessReturnTagRector::class,
		RemoveUselessVarTagRector::class,
		ReturnNeverTypeRector::class,
		SimplifyUselessVariableRector::class,
		TernaryToBooleanOrFalseToBooleanAndRector::class,
		TernaryToNullCoalescingRector::class,
	]);
