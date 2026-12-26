<table>
    <thead>
        <tr>
            <th colspan="3" style="font-weight: bold; text-align: center; font-size: 16px;">
                Reporte de Consulta/Sondeo: {{ $quiz->title }}
            </th>
        </tr>
        <tr>
            <th colspan="3" style="text-align: center;">
                Folio: {{ $quiz->folio }}
            </th>
        </tr>
        <tr>
            <th style="font-weight: bold; background-color: #f3f4f6;">Pregunta</th>
            <th style="font-weight: bold; background-color: #f3f4f6;">Opción</th>
            <th style="font-weight: bold; background-color: #f3f4f6;">Votos Obtenidos</th>
        </tr>
    </thead>
    <tbody>
        @foreach($quiz->questions as $question)
            @foreach($question->options as $option)
                <tr>
                    <td>{{ $question->question_text }}</td>
                    <td>{{ $option->option_text }}</td>
                    <!-- Laravel crea automáticamente el sufijo _count cuando usamos withCount() -->
                    <td>{{ $option->answers_count }}</td> 
                </tr>
            @endforeach
        @endforeach
    </tbody>
</table>