@props(['url'])
<tr>
   <td class="header">
      <a href="{{ $url }}" style="display: inline-block; font-size: 24px; font-weight: 800; color: #15803d; text-decoration: none; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
         @if (trim($slot) === 'Laravel')
             Roomly
         @else
             {!! $slot !!}
         @endif
      </a>
   </td>
</tr>