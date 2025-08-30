<div class="all-endorsements d-flex flex-column gap-2">
    @php
        function renderCollaboratorsBlade($collaborators, $depth = 0)
        {
            foreach ($collaborators as $item) {
                $image = asset('assets/profile_image/' . ($item->collaborater->profile_image ?? 'default.jpg'));
                $name = htmlspecialchars($item->collaborater->name ?? 'Unnamed');
                $role = $item->collaborater->designation ?? 'Parent/Care Giver';

                echo '<div class="d-flex justify-content-start align-items-center gap-2 mb-2 inner-' .
                    ($depth + 1) .
                    '">';
                echo '  <div class="endorsed-image">';
                echo '      <img src="' . $image . '" alt="">';
                echo '  </div>';
                echo '  <div class="endorsed-name">';
                echo '      <p class="mb-0">' . $name . '</p>';
                echo '      <span class="common-pills2">' . $role . '</span>';
                echo '  </div>';
                echo '</div>';

                if (!empty($item->children)) {
                    renderCollaboratorsBlade($item->children, $depth + 1);
                }
            }
        }
    @endphp


    @if (count($collaboratorTree))
        @php renderCollaboratorsBlade($collaboratorTree); @endphp
    @else
        <p>No collaborators found.</p>
    @endif

</div>
