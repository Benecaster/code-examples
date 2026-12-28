<?php
// Limit something in your add-on to some team roles, show by show

// Settings screen: the choices.
foreach ( benecaster_get_team_roles( $show_id ) as $role ) {
    printf(
        '<label><input type="checkbox" name="roles[]" value="%s" %s> %s</label>',
        esc_attr( $role['role'] ),
        checked( in_array( $role['role'], $saved_roles, true ), true, false ),
        esc_html( $role['label'] )
    );
}

// Drawing: is this limited item for the current person on this show?
$held = benecaster_get_user_team_roles( $show_id );
if ( [] === $item['roles'] || [] !== array_intersect( $item['roles'], $held ) ) {
    my_addon_render_item( $item );
}
