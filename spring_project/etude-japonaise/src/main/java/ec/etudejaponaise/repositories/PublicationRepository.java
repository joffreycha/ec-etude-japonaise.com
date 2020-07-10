package ec.etudejaponaise.repositories;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;

import ec.etudejaponaise.models.Publication;

public interface PublicationRepository extends JpaRepository<Publication, Long> {

	public Page<Publication> findByTitleContainsOrAuthorContainsOrSummaryContains(String title, String author, String summary, Pageable pageable);
}
