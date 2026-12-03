<?php

namespace App\Filament\Books;

use App\Filament\Books\PayrollProfessionalRecordResource\Pages;
use App\Models\PayrollProfessionalRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PayrollProfessionalRecordResource extends Resource
{
    protected static ?string $model = PayrollProfessionalRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Payroll Professional';

    protected static ?string $modelLabel = 'Payroll Professional';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('pay_period')->label('Pay period')->required()->maxLength(180),
                Forms\Components\TextInput::make('worker_name')->label('Worker')->required()->maxLength(180),
                Forms\Components\TextInput::make('deduction_amt')->label('Deductions')->numeric(),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\TextInput::make('balance_due')->label('Balance')->numeric(),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pay_period')->label('Pay period')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('worker_name')->label('Worker')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('deduction_amt')->label('Deductions')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('balance_due')->label('Balance')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
